<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class Transaksi extends BaseController
{
    protected $barangModel;
    protected $transaksiModel;
    protected $detailModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->transaksiModel = new TransaksiModel();
        $this->detailModel = new DetailTransaksiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Transaksi Penjualan',
            'barang' => $this->barangModel
                ->where('stok >', 0)
                ->orderBy('nama_barang', 'ASC')
                ->findAll()
        ];

        return view('transaksi/index', $data);
    }

    public function simpan()
    {
        $db = \Config\Database::connect();

        $itemsJson = $this->request->getPost('items');
        $bayar = $this->request->getPost('bayar');

        $items = json_decode($itemsJson, true);

        if (!is_array($items) || empty($items)) {
            return redirect()->to('/transaksi')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        if (!is_numeric($bayar) || (float) $bayar < 0) {
            return redirect()->to('/transaksi')
                ->with('error', 'Nominal pembayaran tidak valid.');
        }

        // Validasi dan gabungkan barang berdasarkan ID.
        $daftarBarang = [];

        foreach ($items as $item) {
            $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
            $jumlah = filter_var($item['jumlah'] ?? null, FILTER_VALIDATE_INT);

            if ($id === false || $id < 1 || $jumlah === false || $jumlah < 1) {
                return redirect()->to('/transaksi')
                    ->with('error', 'Data barang atau jumlah tidak valid.');
            }

            $daftarBarang[$id] = ($daftarBarang[$id] ?? 0) + $jumlah;
        }

        $db->transBegin();

        try {
            $total = 0;
            $detail = [];

            foreach ($daftarBarang as $id => $jumlah) {

                // Kunci baris barang agar stok tidak berubah
                // oleh transaksi lain selama proses berlangsung.
                $barang = $db->query(
                    'SELECT * FROM barang WHERE id = ? FOR UPDATE',
                    [$id]
                )->getRowArray();

                if (!$barang) {
                    throw new \RuntimeException('Barang tidak ditemukan.');
                }

                if ($jumlah > (int) $barang['stok']) {
                    throw new \RuntimeException(
                        'Stok ' . $barang['nama_barang'] . ' tidak mencukupi.'
                    );
                }

                // Harga selalu diambil dari database.
                $harga = (float) $barang['harga'];
                $subtotal = round($harga * $jumlah, 2);

                $total += $subtotal;

                $detail[] = [
                    'barang_id' => $id,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $subtotal
                ];
            }

            $total = round($total, 2);
            $bayar = round((float) $bayar, 2);

            if ($bayar < $total) {
                throw new \RuntimeException(
                    'Uang pembayaran kurang dari total belanja.'
                );
            }

            $kembalian = round($bayar - $total, 2);

            // Simpan transaksi utama.
            $db->table('transaksi')->insert([
                'user_id' => session()->get('user_id'),
                'kode_transaksi' => 'TRX-' . date('YmdHis') . '-' . random_int(1000, 9999),
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian
            ]);

            $transaksiId = $db->insertID();

            if (!$transaksiId) {
                throw new \RuntimeException('Transaksi gagal dibuat.');
            }

            // Simpan detail dan kurangi stok.
            foreach ($detail as $item) {
                $db->table('detail_transaksi')->insert([
                    'transaksi_id' => $transaksiId,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal']
                ]);

                $db->table('barang')
                    ->where('id', $item['barang_id'])
                    ->set('stok', 'stok - ' . (int) $item['jumlah'], false)
                    ->update();
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan transaksi ke database.');
            }

            $db->transCommit();

            return redirect()->to('/transaksi')
                ->with('success', 'Transaksi berhasil disimpan! Kembalian: Rp ' .
                    number_format($kembalian, 0, ',', '.'));
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/transaksi')
                ->with('error', $e->getMessage());
        }
    }
}
