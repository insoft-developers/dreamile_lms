<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_exam_violations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attempt_id')
                ->constrained('dc_exam_attempts')
                ->cascadeOnDelete();

            $table->string('type', 50);

            $table->json('metadata')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(
                ['attempt_id', 'type'],
                'dc_exam_violations_attempt_type_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_exam_violations');
    }
};