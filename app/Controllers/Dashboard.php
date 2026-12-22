<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $kategoriModel = new KategoriModel();
        $transaksiModel = new TransaksiModel();

        $data = [
            'title' => 'Dashboard MiniMart',
            'totalBarang' => $barangModel->countAll(),
            'totalKategori' => $kategoriModel->countAll(),
            'totalTransaksi' => $transaksiModel->countAll(),
        ];

        return view('dashboard', $data);
    }
}
