<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_student_profile_certificates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_account_id')
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            $table->string('certificate_name');
            $table->string('issuer')->nullable();

            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->string('credential_number')->nullable();
            $table->string('credential_url')->nullable();
            $table->string('file_path')->nullable();

            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_student_profile_certificates');
    }
};