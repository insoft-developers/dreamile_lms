<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_exam_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('dc_exams')
                ->cascadeOnDelete();

            $table->string('type', 30)->default('multiple_choice');
            $table->longText('question')->nullable();
            $table->string('question_image')->nullable();

            $table->json('options')->nullable();
            $table->json('option_images')->nullable();

            $table->string('correct_answer', 1)->nullable();
            $table->decimal('points', 8, 2)->default(1);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['exam_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_exam_questions');
    }
};