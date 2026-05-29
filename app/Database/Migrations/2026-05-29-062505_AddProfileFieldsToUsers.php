<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileFieldsToUsers extends Migration
{
    public function up()
    {
         $this->forge->addColumn('users', [

            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'after' => 'username',
            ],

            'photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],

            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],

        ]);
    }

    public function down()
    {
         $this->forge->dropColumn('users', 'name');
        $this->forge->dropColumn('users', 'photo');
        $this->forge->dropColumn('users', 'phone');
    }
}
