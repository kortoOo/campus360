<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $pass = password_hash('Campus360!', PASSWORD_DEFAULT);

        $users = [
            [
                'first_name' => 'Ana', 'last_name' => 'Staff', 'gender' => 'Female',
                'employee_id' => 'EMP-0001', 'email' => 'staff@campus360.test',
                'role' => 'staff', 'status' => 'active', 'password' => $pass,
            ],
            [
                'first_name' => 'Juan', 'last_name' => 'Dela Cruz', 'gender' => 'Male',
                'school_id' => '202600414', 'parent_mobile' => '09171234567',
                'email' => 'student@campus360.test',
                'role' => 'student', 'status' => 'active', 'password' => $pass,
            ],
        ];

        // Skip accounts that already exist so the seeder can be run safely more than once.
        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('email', $user['email'])->countAllResults();
            if (! $exists) {
                $this->db->table('users')->insert($user + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }
}