<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SimplifyProdiTable extends Migration
{
    public function up()
    {
        // Menghapus kolom yang tidak diperlukan lagi
        $this->forge->dropColumn('prodi', 'kode_prodi');
        $this->forge->dropColumn('prodi', 'kaprodi_id');
    }

    public function down()
    {
        // Mengembalikan kolom jika diperlukan
        $this->forge->addColumn('prodi', [
            'kode_prodi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
                'null'       => true,
            ],
            'kaprodi_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
        ]);
    }
}
