<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'kode_transaksi',
        'tanggal',
        'total',
        'bayar',
        'kembalian'
    ];

    protected $useTimestamps = false;
}