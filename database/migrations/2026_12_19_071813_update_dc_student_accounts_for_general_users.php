<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_student_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')
                ->nullable()
                ->change();

            $table->string('name')->nullable()->after('customer_id');

            $table->enum('account_type', ['student', 'general'])
                ->default('student')
                ->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('dc_student_accounts', function (Blueprint $table) {
            $table->dropColumn(['name', 'account_type']);
        });

        // customer_id tidak otomatis dibuat NOT NULL kembali
        // karena mungkin sudah ada akun pengguna umum.
    }
};
