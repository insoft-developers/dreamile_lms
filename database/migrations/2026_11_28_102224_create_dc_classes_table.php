
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_classes', function (Blueprint $table) {
            $table->id();

            // Dosen pengajar
            $table->foreignId('teacher_id')
                ->nullable()
                ->constrained('teachers')
                ->nullOnDelete();

            // Informasi kelas
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();

            // Akademik
            $table->string('semester', 30)->nullable();
            $table->string('academic_year', 20)->nullable();

            // Kuota mahasiswa
            $table->unsignedInteger('quota')->default(30);

            // Status kelas
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_classes');
    }
};
