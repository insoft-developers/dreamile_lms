<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_class_students', function (Blueprint $table) {
            $table->id();

            // Relasi ke kelas
            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            // Relasi ke data mahasiswa CRM
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            // Status keikutsertaan mahasiswa
            // active, completed, dropped
            $table->string('status', 30)->default('active');

            // Tanggal mahasiswa masuk kelas
            $table->timestamp('enrolled_at')->useCurrent();

            $table->timestamps();

            // Satu mahasiswa tidak boleh terdaftar
            // dua kali pada kelas yang sama
            $table->unique(
                ['class_id', 'customer_id'],
                'dc_class_student_unique'
            );

            $table->index(['class_id', 'status']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_class_students');
    }
};
