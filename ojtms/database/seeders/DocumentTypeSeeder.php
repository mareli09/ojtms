<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DocumentType;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentType::create(['name' => 'Registration Card']);
        DocumentType::create(['name' => 'Parent Waiver']);
        DocumentType::create(['name' => 'MOA (Notarized)']);
        DocumentType::create(['name' => 'Daily Time Record (DTR)']);
        DocumentType::create(['name' => 'Weekly Report']);
        DocumentType::create(['name' => 'Monthly Appraisal']);
        DocumentType::create(['name' => 'Certificate of Completion']);
        DocumentType::create(['name' => 'Company Endorsement']);
        DocumentType::create(['name' => 'Supervisor Evaluation']);
    }
}
