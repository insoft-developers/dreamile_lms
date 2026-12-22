<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_exam_attempts', function (Blueprint $table) {
            $table->unique(
                ['exam_id', 'customer_id', 'attempt_number'],
                'dc_exam_attempt_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('dc_exam_attempts', function (Blueprint $table) {
            $table->dropUnique('dc_exam_attempt_unique');
        });
    }
};