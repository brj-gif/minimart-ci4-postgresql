<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;

class Barang extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Barang',
            'barang' => $this->barangModel
                ->select('barang.*, kategori.nama_kategori')
                ->join('kategori', 'kategori.id = barang.kategori_id')
                ->orderBy('barang.id', 'DESC')
                ->findAll()
        ];

        return view('barang/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Barang',
            'kategori' => $this->kategoriModel->findAll()
        ];

        return view('barang/tambah', $data);
    }

    public function simpan()
    {
        if (!$this->validate([
            'kategori_id' => 'required|integer',
            'kode_barang' => 'required|min_length[3]|max_length[30]',
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'harga' => 'required|decimal|greater_than[0]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->insert([
            'kategori_id' => $this->request->getPost('kategori_id'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak ditemukan.');
        }

        return view('barang/edit', [
            'title' => 'Edit Barang',
            'item' => $barang,
            'kategori' => $this->kategoriModel->findAll()
        ]);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak ditemukan.');
        }

        if (!$this->validate([
            'kategori_id' => 'required|integer',
            'kode_barang' => 'required|min_length[3]|max_length[30]',
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'harga' => 'required|decimal|greater_than[0]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->update($id, [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak ditemukan.');
        }

        try {
            $this->barangModel->delete($id);

            return redirect()->to('/barang')
                ->with('success', 'Barang berhasil dihapus!');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to('/barang')
                ->with('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }
    }
}
