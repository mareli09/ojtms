<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentDocument;
use App\Models\DTRRecord;
use App\Models\IncidentReport;
use App\Models\Internship;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create internship records for student 1 and 2
        Internship::create([
            'student_id' => 1,
            'start_date' => now()->subMonths(2),
            'end_date' => now()->addMonths(1),
            'include_weekends' => false,
            'exclude_weekends' => false,
        ]);

        Internship::create([
            'student_id' => 2,
            'start_date' => now()->subMonths(3),
            'end_date' => now()->addMonth(),
            'include_weekends' => false,
            'exclude_weekends' => false,
        ]);

        // Create sample DTR records for student 1
        for ($i = 0; $i < 10; $i++) {
            DTRRecord::create([
                'student_id' => 1,
                'date_worked' => now()->subDays(10 - $i),
                'hours_rendered' => 8,
                'file_path' => 'dtr/sample_dtr_' . $i . '.pdf',
            ]);
        }

        // Create sample DTR records for student 2
        for ($i = 0; $i < 15; $i++) {
            DTRRecord::create([
                'student_id' => 2,
                'date_worked' => now()->subDays(15 - $i),
                'hours_rendered' => 8,
                'file_path' => 'dtr/sample_dtr_' . $i . '.pdf',
            ]);
        }

        // Create sample documents for student 1
        StudentDocument::create([
            'student_id' => 1,
            'document_type_id' => 2, // Parent Waiver
            'file_path' => 'documents/parent_waiver_1.pdf',
            'status' => 'Approved',
            'locked' => false,
            'validated_by' => 1,
        ]);

        StudentDocument::create([
            'student_id' => 1,
            'document_type_id' => 3, // MOA
            'file_path' => 'documents/moa_1.pdf',
            'status' => 'Approved',
            'locked' => false,
            'validated_by' => 1,
        ]);

        StudentDocument::create([
            'student_id' => 1,
            'document_type_id' => 4, // DTR
            'file_path' => 'documents/dtr_1.pdf',
            'status' => 'Pending',
            'locked' => true,
            'validated_by' => null,
        ]);

        // Create sample documents for student 2
        StudentDocument::create([
            'student_id' => 2,
            'document_type_id' => 2, // Parent Waiver
            'file_path' => 'documents/parent_waiver_2.pdf',
            'status' => 'Approved',
            'locked' => false,
            'validated_by' => 2,
        ]);

        StudentDocument::create([
            'student_id' => 2,
            'document_type_id' => 3, // MOA
            'file_path' => 'documents/moa_2.pdf',
            'status' => 'Rejected',
            'locked' => true,
            'validated_by' => 2,
        ]);

        // Create sample incident reports
        IncidentReport::create([
            'student_id' => 1,
            'description' => 'Supervisor assigned excessive workload without proper guidance',
            'evidence_path' => 'incidents/evidence_1.pdf',
            'date_reported' => now()->subDays(5),
            'status' => 'Under Review',
        ]);

        IncidentReport::create([
            'student_id' => 2,
            'description' => 'Equipment provided was outdated and not functional',
            'evidence_path' => 'incidents/evidence_2.pdf',
            'date_reported' => now()->subDays(2),
            'status' => 'Resolved',
        ]);

        IncidentReport::create([
            'student_id' => 1,
            'description' => 'Workplace safety concerns regarding lack of protective equipment',
            'evidence_path' => null,
            'date_reported' => now()->subDays(1),
            'status' => 'Under Review',
        ]);
    }
}
