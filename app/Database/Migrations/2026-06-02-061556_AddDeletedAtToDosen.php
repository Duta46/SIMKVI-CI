<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToDosen extends Migration
{
    public function up()
    {
        $fields = [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'updated_at'
            ],
        ];
        $this->forge->addColumn('dosen', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('dosen', 'deleted_at');
    }
}
