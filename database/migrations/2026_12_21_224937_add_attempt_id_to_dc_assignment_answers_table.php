<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_assignment_answers', function (Blueprint $table) {
            // Buat index baru terlebih dahulu.
            $table->unique(
                ['question_id', 'attempt_id'],
                'dc_question_attempt_unique'
            );
        });

        Schema::table('dc_assignment_answers', function (Blueprint $table) {
            // Setelah index baru tersedia, hapus index lama.
            $table->dropUnique('dc_question_customer_unique');
        });
    }

    public function down(): void
    {
        Schema::table('dc_assignment_answers', function (Blueprint $table) {
            // Pulihkan index lama terlebih dahulu.
            $table->unique(
                ['question_id', 'customer_id'],
                'dc_question_customer_unique'
            );
        });

        Schema::table('dc_assignment_answers', function (Blueprint $table) {
            $table->dropUnique('dc_question_attempt_unique');
        });
    }
};
