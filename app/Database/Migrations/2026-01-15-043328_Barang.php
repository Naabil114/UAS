<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Barang extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id' => [
            'type' => 'INT',
            'auto_increment' => true,
        ],
        'nama' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],
        'harga' => [
            'type' => 'INT',
        ],
        'stok' => [
            'type' => 'INT',
        ],
        'gambar' => [
            'type' => 'TEXT',
        ],
    ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('barang');
    }

    public function down()
    {
        //
    }
}
