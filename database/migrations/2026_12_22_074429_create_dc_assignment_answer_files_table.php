<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_assignment_answer_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('answer_id')
                ->constrained('dc_assignment_answers')
                ->cascadeOnDelete();

            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            $table->index('answer_id', 'answer_files_answer_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_assignment_answer_files');
    }
};
