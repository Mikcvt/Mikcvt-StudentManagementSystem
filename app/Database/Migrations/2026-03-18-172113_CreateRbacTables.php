<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRbacTables extends Migration
{
    public function up()
    {
        // 1. Create Roles Table
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true], // slug
            'label'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles');

        // 2. Add role_id to users table
        $fields = [
            'role_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id' // Put it near the start
            ]
        ];
        $this->forge->addColumn('users', $fields);
        
        // 3. Add Foreign Key (if supported/desired)
        // $this->db->query('ALTER TABLE `users` ADD CONSTRAINT `fk_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // 1. Remove Foreign Key (if added via query)
        // $this->db->query('ALTER TABLE `users` DROP FOREIGN KEY `fk_users_role_id`');
        
        // 2. Remove role_id from users
        $this->forge->dropColumn('users', 'role_id');
        
        // 3. Drop Roles Table
        $this->forge->dropTable('roles');
    }
}
