<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTridarma extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'dosen_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'perguruan_tinggi' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'kegiatan_mbkm' => [
                'type' => 'TEXT',
            ],
            'waktu_mulai' => [
                'type' => 'DATE',
            ],
            'waktu_berakhir' => [
                'type' => 'DATE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tridarma');
    }

    public function down()
    {
        $this->forge->dropTable('tridarma');
    }
}
