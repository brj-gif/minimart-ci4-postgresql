<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Kategori',
            'kategori' => $this->kategoriModel->findAll()
        ];

        return view('kategori/index', $data);
    }


    public function tambah()
    {
        return view('kategori/tambah', [
            'title' => 'Tambah Kategori'
        ]);
    }

    public function simpan()
    {
        $nama = $this->request->getPost('nama_kategori');

        if (!$this->validate([
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.'
                ]
            ]
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->save([
            'nama_kategori' => $nama
        ]);

        return redirect()->to('/kategori')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        return view('kategori/edit', [
            'title' => 'Edit Kategori',
            'item' => $kategori
        ]);
    }

    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        if (!$this->validate([
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.'
                ]
            ]
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->to('/kategori')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/kategori')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        if ($this->kategoriModel->delete($id)) {
            return redirect()->to('/kategori')
                ->with('success', 'Kategori berhasil dihapus!');
        }

        return redirect()->to('/kategori')
            ->with('error', 'Kategori gagal dihapus.');
    }
}
