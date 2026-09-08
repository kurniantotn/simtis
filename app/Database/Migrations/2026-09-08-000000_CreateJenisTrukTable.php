<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJenisTrukTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_jenis_truk' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_jenis_truk' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_jenis_truk', true);
        $this->forge->createTable('jenis_truk');
    }

    public function down()
    {
        $this->forge->dropTable('jenis_truk');
    }
}
