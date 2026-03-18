<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run()
    {
        // 1. Insert Roles
        $roles = [
            [
                'name'        => 'admin',
                'label'       => 'Administrator',
                'description' => 'Full access to all system features including role assignments.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'teacher',
                'label'       => 'Teacher',
                'description' => 'Can manage students and attendance records.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'student',
                'label'       => 'Student',
                'description' => 'Can view own dashboard and profile.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'coordinator',
                'label'       => 'Coordinator',
                'description' => 'Challenge role for testing coordinator filters.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert and get IDs
        $this->db->table('roles')->insertBatch($roles);
        
        // Fetch IDs to ensure correct mapping
        $adminRole = $this->db->table('roles')->where('name', 'admin')->get()->getRow();
        $teacherRole = $this->db->table('roles')->where('name', 'teacher')->get()->getRow();
        $studentRole = $this->db->table('roles')->where('name', 'student')->get()->getRow();
        $coordRole = $this->db->table('roles')->where('name', 'coordinator')->get()->getRow();

        // 2. Insert 4 demo users
        $password = password_hash('Password1', PASSWORD_BCRYPT);
        
        $users = [
            [
                'role_id'  => $adminRole->id,
                'name'     => 'Admin User',
                'email'    => 'admin@school.edu',
                'password' => $password,
            ],
            [
                'role_id'  => $teacherRole->id,
                'name'     => 'Teacher User',
                'email'    => 'teacher@school.edu',
                'password' => $password,
            ],
            [
                'role_id'  => $studentRole->id,
                'name'     => 'Student User',
                'email'    => 'student@school.edu',
                'password' => $password,
            ],
            [
                'role_id'  => $coordRole->id,
                'name'     => 'Coordinator User',
                'email'    => 'coordinator@school.edu',
                'password' => $password,
            ],
        ];

        // Ensure users don't duplicate on re-seeding
        foreach ($users as $user) {
            $existing = $this->db->table('users')->where('email', $user['email'])->get()->getRow();
            if (!$existing) {
                $this->db->table('users')->insert($user);
            } else {
                $this->db->table('users')->where('id', $existing->id)->update(['role_id' => $user['role_id'], 'password' => $password]);
            }
        }
    }
}
