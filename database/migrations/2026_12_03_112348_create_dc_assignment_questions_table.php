<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_assignment_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('dc_assignments')
                ->cascadeOnDelete();

            // multiple_choice atau essay
            $table->string('type', 30)->default('multiple_choice');

            // Isi pertanyaan
            $table->longText('question');

            // Gambar soal (opsional)
            $table->string('question_image')->nullable();

            // Pilihan A, B, C, D
            $table->json('options')->nullable();

            // Gambar untuk setiap pilihan (opsional)
            $table->json('option_images')->nullable();

            // Jawaban benar, misalnya A, B, C, atau D
            $table->string('correct_answer', 1)->nullable();

            $table->decimal('points', 8, 2)->default(1);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['assignment_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_assignment_questions');
    }
};