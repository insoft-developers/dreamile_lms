
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_exams', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnDelete();

            $table->string('title', 200);
            $table->text('description')->nullable();

            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();

            $table->unsignedInteger('duration_minutes')->default(60);
            $table->unsignedInteger('max_attempts')->default(1);

            $table->decimal('max_score', 8, 2)->default(100);
            $table->decimal('passing_score', 8, 2)->default(70);

            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);

            $table->boolean('show_result')->default(false);
            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index(['class_id', 'is_published']);
            $table->index(['teacher_id', 'start_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_exams');
    }
};
