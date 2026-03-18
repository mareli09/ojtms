<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('include_weekends')->default(false);
            $table->boolean('exclude_weekends')->default(false);
            $table->json('holidays')->nullable();
            $table->json('no_report_days')->nullable();
            $table->timestamps();
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('document_type_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->boolean('locked')->default(true);
            $table->foreignId('validated_by')->nullable()->constrained('faculty')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('dtr_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date_worked');
            $table->decimal('hours_rendered', 5, 2);
            $table->string('file_path');
            $table->timestamps();
        });

        Schema::create('weekly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->foreignId('validated_by')->nullable()->constrained('faculty')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('monthly_appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->foreignId('validated_by')->nullable()->constrained('faculty')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_appraisals');
        Schema::dropIfExists('weekly_reports');
        Schema::dropIfExists('dtr_records');
        Schema::dropIfExists('student_documents');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('internships');
    }
};
