<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'harga',
        'stok'
    ];

    protected $useTimestamps = true;
}