<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dc_exam_attempts', function (Blueprint $table) {
            $table->dateTime('expires_at')->nullable()->after('started_at');
        });
    }

    public function down(): void
    {
        Schema::table('dc_exam_attempts', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};
