<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_exam_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained('dc_exam_questions')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->longText('answer_text')->nullable();
            $table->string('answer_image')->nullable();

            $table->decimal('score', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();

            $table->dateTime('submitted_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['question_id', 'customer_id'],
                'dc_exam_question_customer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_exam_answers');
    }
};