<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | COURSE EXAMS
        |--------------------------------------------------------------------------
        */
        Schema::create('dc_course_exams', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->decimal('passing_score', 5, 2)->default(70);
            $table->unsignedSmallInteger('max_attempts')->default(3);
            // max_attempts = 0 berarti tidak dibatasi.

            $table->boolean('is_required')->default(true);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->boolean('show_result')->default(true);
            $table->boolean('is_published')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['course_id', 'is_published']);
        });

        /*
        |--------------------------------------------------------------------------
        | COURSE EXAM QUESTIONS
        |--------------------------------------------------------------------------
        */
        Schema::create('dc_course_exam_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('dc_course_exams')
                ->cascadeOnDelete();

            $table->text('question');
            // multiple_choice atau essay
            $table->string('question_type', 30)->default('multiple_choice');

            $table->decimal('points', 8, 2)->default(1);
            $table->text('explanation')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['exam_id', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | COURSE EXAM OPTIONS
        |--------------------------------------------------------------------------
        */
        Schema::create('dc_course_exam_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained('dc_course_exam_questions')
                ->cascadeOnDelete();

            $table->text('option_text');
            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['question_id', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | COURSE EXAM ATTEMPTS
        |--------------------------------------------------------------------------
        */
        Schema::create('dc_course_exam_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('dc_course_exams')
                ->cascadeOnDelete();

            $table->foreignId('student_account_id')
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            // in_progress, submitted, graded
            $table->string('status', 30)->default('in_progress');

            $table->decimal('score', 8, 2)->nullable();
            $table->boolean('is_passed')->default(false);

            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();

            $table->timestamps();

            $table->index(['exam_id', 'student_account_id']);
            $table->index(['student_account_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | COURSE EXAM ANSWERS
        |--------------------------------------------------------------------------
        */
        Schema::create('dc_course_exam_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attempt_id')
                ->constrained('dc_course_exam_attempts')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('dc_course_exam_questions')
                ->cascadeOnDelete();

            $table->foreignId('selected_option_id')
                ->nullable()
                ->constrained('dc_course_exam_options')
                ->nullOnDelete();

            $table->longText('answer_text')->nullable();

            $table->decimal('score', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();

            $table->timestamp('answered_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['attempt_id', 'question_id'],
                'dc_course_exam_answer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_course_exam_answers');
        Schema::dropIfExists('dc_course_exam_attempts');
        Schema::dropIfExists('dc_course_exam_options');
        Schema::dropIfExists('dc_course_exam_questions');
        Schema::dropIfExists('dc_course_exams');
    }
};
