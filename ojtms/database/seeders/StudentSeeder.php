<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create student user 1
        $user = User::create([
            'username' => 'student123',
            'password' => Hash::make('student123'),
            'role' => 'student',
            'status' => true,
            'archive' => false,
        ]);

        // Create student profile
        Student::create([
            'user_id' => $user->id,
            'student_id' => 'STU-001',
            'first_name' => 'Rafael',
            'middle_name' => 'De',
            'last_name' => 'Leon',
            'department' => 'Information Technology',
            'email' => 'rafael.deleon@ojtms.local',
            'contact' => '09555555555',
            'faculty_id' => 1,
            'company_id' => 1,
            'registration_card_approved_at' => now(),
        ]);

        // Create student user 2
        $user2 = User::create([
            'username' => 'student2',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => true,
            'archive' => false,
        ]);

        Student::create([
            'user_id' => $user2->id,
            'student_id' => 'STU-002',
            'first_name' => 'Anna',
            'middle_name' => 'Marie',
            'last_name' => 'Gonzales',
            'department' => 'Engineering',
            'email' => 'anna.gonzales@ojtms.local',
            'contact' => '09666666666',
            'faculty_id' => 2,
            'company_id' => 2,
            'registration_card_approved_at' => now(),
        ]);

        // Create student user 3
        $user3 = User::create([
            'username' => 'student3',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => true,
            'archive' => false,
        ]);

        Student::create([
            'user_id' => $user3->id,
            'student_id' => 'STU-003',
            'first_name' => 'Marcus',
            'middle_name' => 'James',
            'last_name' => 'Aquino',
            'department' => 'Business Administration',
            'email' => 'marcus.aquino@ojtms.local',
            'contact' => '09777777777',
            'faculty_id' => 3,
            'company_id' => 3,
            'registration_card_approved_at' => now(),
        ]);

        // Create student user 4 (not approved)
        $user4 = User::create([
            'username' => 'student4',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => true,
            'archive' => false,
        ]);

        Student::create([
            'user_id' => $user4->id,
            'student_id' => 'STU-004',
            'first_name' => 'Sophia',
            'middle_name' => 'Nicole',
            'last_name' => 'Torres',
            'department' => 'Information Technology',
            'email' => 'sophia.torres@ojtms.local',
            'contact' => '09888888888',
            'faculty_id' => 1,
            'company_id' => null,
            'registration_card_approved_at' => null,
        ]);
    }
}
