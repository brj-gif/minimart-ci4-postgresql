<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'user_id' => [
                'type' => 'INTEGER',
            ],
            'kode_transaksi' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'unique' => true,
            ],
            'tanggal' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'total' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'bayar' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'kembalian' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
                'default' => 0,
            ],
        ]);

        $this->forge->addPrimaryKey('id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi');
    }
}
