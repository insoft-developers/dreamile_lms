<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_student_accounts', function (Blueprint $table) {
            $table->string('phone_number', 30)->nullable();
            $table->text('full_address')->nullable();
            $table->string('photo_profile')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dc_student_accounts', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'full_address',
                'photo_profile',
            ]);
        });
    }
};