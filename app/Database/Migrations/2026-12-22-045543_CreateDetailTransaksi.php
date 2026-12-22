<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'transaksi_id' => [
                'type' => 'INTEGER',
            ],
            'barang_id' => [
                'type' => 'INTEGER',
            ],
            'jumlah' => [
                'type' => 'INTEGER',
            ],
            'harga' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
            ],
            'subtotal' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
            ],
        ]);

        $this->forge->addPrimaryKey('id');

        $this->forge->addForeignKey(
            'transaksi_id',
            'transaksi',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'barang_id',
            'barang',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('detail_transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('detail_transaksi');
    }
}
