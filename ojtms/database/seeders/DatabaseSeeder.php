<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed supporting data first
        $this->call([
            CompanySeeder::class,
            DocumentTypeSeeder::class,
        ]);

        // Then seed users by role
        $this->call([
            AdminSeeder::class,
            FacultySeeder::class,
            StudentSeeder::class,
        ]);

        // Finally seed test data for development/testing
        $this->call([
            TestDataSeeder::class,
        ]);
    }
}
