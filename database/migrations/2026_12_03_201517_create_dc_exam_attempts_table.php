<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_exam_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('dc_exams')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedInteger('attempt_number')->default(1);

            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();

            $table->decimal('total_score', 8, 2)->nullable();

            $table->string('status', 20)->default('in_progress');
            // in_progress, submitted, expired, graded

            $table->timestamps();

            $table->index(['exam_id', 'customer_id']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_exam_attempts');
    }
};