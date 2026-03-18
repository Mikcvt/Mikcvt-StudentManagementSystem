<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGenderToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'gender' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'name'
            ],
        ]);
    }

    public function down()
    {
        //
    }
}
