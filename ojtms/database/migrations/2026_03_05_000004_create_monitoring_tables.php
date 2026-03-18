<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_calendar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->boolean('is_holiday')->default(false);
            $table->boolean('no_report')->default(false);
            $table->timestamps();
        });

        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->string('evidence_path')->nullable();
            $table->date('date_reported');
            $table->enum('status', ['Under Review', 'Resolved', 'Student Pulled Out'])->default('Under Review');
            $table->timestamps();
        });

        Schema::create('reflections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->text('internship_experience');
            $table->text('problems_encountered');
            $table->text('suggestions');
            $table->text('feedback');
            $table->timestamps();
        });

        Schema::create('ai_analytics', function (Blueprint $table) {
            $table->id();
            $table->text('input_data');
            $table->text('summary');
            $table->timestamps();
        });

        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
        Schema::dropIfExists('ai_analytics');
        Schema::dropIfExists('reflections');
        Schema::dropIfExists('incident_reports');
        Schema::dropIfExists('internship_calendar');
    }
};
