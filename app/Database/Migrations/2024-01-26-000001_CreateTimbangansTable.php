<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTimbangansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'      => true,
                'auto_increment' => true,
            ],
            'ticket' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'tanggal_timbang1' => [
                'type' => 'DATE',
            ],
            'jam_timbang1' => [
                'type' => 'TIME',
            ],
            'tanggal_timbang2' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'jam_timbang2' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'id_truck' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'  => true,
            ],
            'id_tps' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'  => true,
            ],
            'id_sopir' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'  => true,
            ],
            'relasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'berat1' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'berat2' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'berat_netto' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'harga' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'total' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'      => true,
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

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_truck', 'trucks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_tps', 'tps', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_sopir', 'sopirs', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('timbangans');
    }

    public function down()
    {
        $this->forge->dropTable('timbangans');
    }
}