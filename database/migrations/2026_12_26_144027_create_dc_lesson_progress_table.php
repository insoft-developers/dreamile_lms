<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_lesson_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_account_id')
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            $table->foreignId('course_lesson_id')
                ->constrained('course_lessons')
                ->cascadeOnDelete();

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Satu peserta hanya memiliki satu progress per materi
            $table->unique(
                ['student_account_id', 'course_lesson_id'],
                'dc_lesson_progress_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_lesson_progress');
    }
};
