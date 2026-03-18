<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DashboardSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create();
        
        $genders = ['Male', 'Female'];
        
        // 1. Seed Students
        $students = [];
        for ($i = 1; $i <= 50; $i++) {
            $students[] = [
                'first_name' => $faker->firstName,
                'last_name'  => $faker->lastName,
                'gender'     => $genders[array_rand($genders)],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        $this->db->table('students')->insertBatch($students);
        
        // 2. Seed Attendance for the last 30 days
        $attendances = [];
        $statuses = ['Present', 'Present', 'Present', 'Present', 'Absent', 'Late']; // Weighted towards Present
        
        for ($day = 30; $day >= 0; $day--) {
            $date = date('Y-m-d', strtotime("-$day days"));
            
            // Skip weekends for a more realistic school attendance
            $dayOfWeek = date('N', strtotime($date));
            if ($dayOfWeek >= 6) continue;
            
            for ($studentId = 1; $studentId <= 50; $studentId++) {
                $attendances[] = [
                    'student_id' => $studentId,
                    'date'       => $date,
                    'status'     => $statuses[array_rand($statuses)],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }
        
        // Insert in chunks to avoid memory issues
        $chunks = array_chunk($attendances, 500);
        foreach ($chunks as $chunk) {
            $this->db->table('attendance')->insertBatch($chunk);
        }
    }
}
