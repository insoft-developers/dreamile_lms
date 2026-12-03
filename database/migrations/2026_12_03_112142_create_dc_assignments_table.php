<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnDelete();

            $table->string('title', 200);
            $table->text('description')->nullable();

            // assignment = Tugas, quiz = Ujian
            $table->string('type', 20)->default('assignment');

            $table->unsignedInteger('duration_minutes')->nullable();

            $table->dateTime('start_at')->nullable();
            $table->dateTime('deadline_at')->nullable();

            $table->decimal('max_score', 8, 2)->default(100);

            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index(['class_id', 'type']);
            $table->index(['teacher_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_assignments');
    }
};
