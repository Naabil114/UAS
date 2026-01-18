<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class JenisBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id' => [
            'type' => 'INT',
            'auto_increment' => true,
        ],
        'nama_jenis' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],
        'keterangan' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
        ],
        
    ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('jenis_barang');
    }
    
    public function down()
    {
        //
    }
}
