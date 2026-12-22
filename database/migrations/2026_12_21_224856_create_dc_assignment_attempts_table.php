<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_assignment_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('dc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedInteger('attempt_number')->default(1);

            $table->string('status', 30)->default('in_progress');

            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();

            $table->boolean('is_late')->default(false);

            $table->decimal('total_score', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();
            $table->dateTime('graded_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['assignment_id', 'customer_id', 'attempt_number'],
                'assignment_customer_attempt_unique'
            );

            $table->index(
                ['assignment_id', 'customer_id'],
                'assignment_customer_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_assignment_attempts');
    }
};
