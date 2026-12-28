<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_student_public_profiles', function (Blueprint $table) {
            $table->id();

            // Relasi ke akun mahasiswa
            $table->foreignId('student_account_id')
                ->unique()
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            // Identitas profil publik
            $table->string('slug')->unique();
            $table->string('headline')->nullable();

            // Biodata
            $table->string('full_name')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();

            // Profil dan banner
            $table->string('photo_path')->nullable();
            $table->string('banner_path')->nullable();

            // Informasi profesional
            $table->text('bio')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();

            // Pengaturan publikasi
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index('is_published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_student_public_profiles');
    }
};