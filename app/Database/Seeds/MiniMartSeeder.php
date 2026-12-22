<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MiniMartSeeder extends Seeder
{
    public function run()
    {
        // Membuat akun admin jika belum tersedia
        $admin = $this->db->table('users')
            ->where('username', 'admin')
            ->get()
            ->getRowArray();

        if (!$admin) {
            $this->db->table('users')->insert([
                'nama'     => 'Administrator',
                'username' => 'admin',
                'password' => password_hash(
                    'Admin123!',
                    PASSWORD_DEFAULT
                ),
            ]);
        }

        // Membuat kategori jika tabel masih kosong
        if ($this->db->table('kategori')->countAllResults() == 0) {
            $kategori = [
                ['nama_kategori' => 'Makanan'],
                ['nama_kategori' => 'Minuman'],
                ['nama_kategori' => 'Kebutuhan Rumah Tangga'],
                ['nama_kategori' => 'Perawatan Tubuh'],
            ];

            $this->db->table('kategori')->insertBatch($kategori);
        }

        // Membuat barang contoh jika tabel masih kosong
        if ($this->db->table('barang')->countAllResults() == 0) {

            $makanan = $this->db->table('kategori')
                ->where('nama_kategori', 'Makanan')
                ->get()
                ->getRowArray();

            $minuman = $this->db->table('kategori')
                ->where('nama_kategori', 'Minuman')
                ->get()
                ->getRowArray();

            $barang = [
                [
                    'kategori_id' => $makanan['id'],
                    'kode_barang' => 'BRG001',
                    'nama_barang' => 'Indomie Goreng',
                    'harga' => 3500,
                    'stok' => 50,
                ],
                [
                    'kategori_id' => $makanan['id'],
                    'kode_barang' => 'BRG002',
                    'nama_barang' => 'Roti Cokelat',
                    'harga' => 5000,
                    'stok' => 30,
                ],
                [
                    'kategori_id' => $minuman['id'],
                    'kode_barang' => 'BRG003',
                    'nama_barang' => 'Aqua 600ml',
                    'harga' => 4000,
                    'stok' => 40,
                ],
            ];

            $this->db->table('barang')->insertBatch($barang);
        }
    }
}
