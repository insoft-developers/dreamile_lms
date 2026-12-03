<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_assignment_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained('dc_assignment_questions')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            // Jawaban teks atau pilihan A/B/C/D
            $table->longText('answer_text')->nullable();

            // Gambar jawaban mahasiswa (opsional)
            $table->string('answer_image')->nullable();

            // Nilai dan koreksi dosen
            $table->decimal('score', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();

            $table->dateTime('submitted_at')->nullable();

            $table->timestamps();

            // Satu mahasiswa hanya memiliki satu jawaban per soal
            $table->unique(
                ['question_id', 'customer_id'],
                'dc_question_customer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_assignment_answers');
    }
};