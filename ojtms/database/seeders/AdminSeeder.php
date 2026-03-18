<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $user = User::create([
            'username' => 'admin123',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => true,
            'archive' => false,
        ]);

        // Create admin profile
        Admin::create([
            'user_id' => $user->id,
            'employee_id' => 'ADM-001',
            'first_name' => 'John',
            'middle_name' => 'Michael',
            'last_name' => 'Administrator',
            'department' => 'Information Technology',
            'email' => 'admin@ojtms.local',
            'contact' => '09123456789',
        ]);

        // Create second admin for testing
        $user2 = User::create([
            'username' => 'admin2',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => true,
            'archive' => false,
        ]);

        Admin::create([
            'user_id' => $user2->id,
            'employee_id' => 'ADM-002',
            'first_name' => 'Jane',
            'middle_name' => 'Rose',
            'last_name' => 'Smith',
            'department' => 'Information Technology',
            'email' => 'admin2@ojtms.local',
            'contact' => '09987654321',
        ]);
    }
}
