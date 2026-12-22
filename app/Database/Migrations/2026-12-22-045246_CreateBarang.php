<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'SERIAL',
            ],
            'kategori_id' => [
                'type' => 'INTEGER',
            ],
            'kode_barang' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'unique' => true,
            ],
            'nama_barang' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'harga' => [
                'type' => 'NUMERIC',
                'constraint' => '12,2',
            ],
            'stok' => [
                'type' => 'INTEGER',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey(
            'kategori_id',
            'kategori',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('barang');
    }

    public function down()
    {
        $this->forge->dropTable('barang');
    }
}