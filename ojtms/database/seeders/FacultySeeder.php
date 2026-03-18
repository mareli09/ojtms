<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Faculty;
use Illuminate\Support\Facades\Hash;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create faculty user 1
        $user = User::create([
            'username' => 'faculty123',
            'password' => Hash::make('faculty123'),
            'role' => 'faculty',
            'status' => true,
            'archive' => false,
        ]);

        // Create faculty profile
        Faculty::create([
            'user_id' => $user->id,
            'faculty_id' => 'FAC-001',
            'first_name' => 'Maria',
            'middle_name' => 'Cruz',
            'last_name' => 'Reyes',
            'department' => 'Engineering',
            'email' => 'maria.reyes@ojtms.local',
            'contact' => '09111111111',
        ]);

        // Create faculty user 2
        $user2 = User::create([
            'username' => 'faculty2',
            'password' => Hash::make('password123'),
            'role' => 'faculty',
            'status' => true,
            'archive' => false,
        ]);

        Faculty::create([
            'user_id' => $user2->id,
            'faculty_id' => 'FAC-002',
            'first_name' => 'Antonio',
            'middle_name' => 'Garcia',
            'last_name' => 'Santos',
            'department' => 'Information Technology',
            'email' => 'antonio.santos@ojtms.local',
            'contact' => '09222222222',
        ]);

        // Create faculty user 3
        $user3 = User::create([
            'username' => 'faculty3',
            'password' => Hash::make('password123'),
            'role' => 'faculty',
            'status' => true,
            'archive' => false,
        ]);

        Faculty::create([
            'user_id' => $user3->id,
            'faculty_id' => 'FAC-003',
            'first_name' => 'Elena',
            'middle_name' => 'Luz',
            'last_name' => 'Fernandez',
            'department' => 'Business Administration',
            'email' => 'elena.fernandez@ojtms.local',
            'contact' => '09333333333',
        ]);
    }
}
