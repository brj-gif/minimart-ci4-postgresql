<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Riwayat extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Riwayat Transaksi',
            'transaksi' => $this->transaksiModel
                ->select('transaksi.*, users.nama AS nama_kasir')
                ->join('users', 'users.id = transaksi.user_id')
                ->orderBy('transaksi.id', 'DESC')
                ->findAll()
        ];

        return view('riwayat/index', $data);
    }

    public function detail($id)
    {
        $transaksi = $this->transaksiModel
            ->select('transaksi.*, users.nama AS nama_kasir')
            ->join('users', 'users.id = transaksi.user_id')
            ->find($id);

        if (!$transaksi) {
            return redirect()->to('/riwayat')
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        $detailModel = new \App\Models\DetailTransaksiModel();

        $detail = $detailModel
            ->select('detail_transaksi.*, barang.kode_barang, barang.nama_barang')
            ->join('barang', 'barang.id = detail_transaksi.barang_id')
            ->where('transaksi_id', $id)
            ->findAll();

        return view('riwayat/detail', [
            'title' => 'Detail Transaksi',
            'transaksi' => $transaksi,
            'detail' => $detail
        ]);
    }
}
