<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Registration Card Submission
        Schema::create('registration_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('date_enrolled');
            $table->string('ojt_class_schedule'); // e.g., "MWF 9AM-12PM"
            $table->string('section'); // Section grouping
            $table->unsignedBigInteger('assigned_faculty_id')->nullable();
            $table->foreign('assigned_faculty_id')->references('id')->on('faculty')->onDelete('set null');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('faculty');
            $table->timestamps();
        });

        // Medical Certificate
        Schema::create('medical_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('date_of_medical');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('faculty');
            $table->timestamps();
        });

        // OJT Kit Receipt
        Schema::create('ojt_kit_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('payment_date');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('faculty');
            $table->timestamps();
        });

        // Waiver Upload
        Schema::create('waivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('faculty');
            $table->timestamps();
        });

        // Weekly & Monthly Reports (Enhanced)
        Schema::create('odt_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->enum('type', ['Weekly', 'Monthly', 'MOA']); // Report type
            $table->string('file_path');
            $table->text('remarks')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->boolean('editable')->default(true); // Can student edit
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('faculty');
            $table->timestamps();
        });

        // OJT Hours Tracking (Enhanced)
        Schema::table('dtr_records', function (Blueprint $table) {
            if (!Schema::hasColumn('dtr_records', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('hours_rendered');
                $table->foreign('verified_by')->references('id')->on('faculty')->onDelete('set null');
            }
        });

        // Faculty-Section Assignment
        Schema::create('faculty_section_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculty')->onDelete('cascade');
            $table->string('section');
            $table->unique(['faculty_id', 'section']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty_section_assignments');
        Schema::dropIfExists('odt_reports');
        Schema::dropIfExists('waivers');
        Schema::dropIfExists('ojt_kit_receipts');
        Schema::dropIfExists('medical_certificates');
        Schema::dropIfExists('registration_cards');
    }
};
