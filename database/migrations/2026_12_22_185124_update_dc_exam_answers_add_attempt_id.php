<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_exam_answers', function (Blueprint $table) {
            // Buat unique index baru terlebih dahulu.
            // Index ini juga mendukung foreign key question_id.
            $table->unique(
                ['question_id', 'attempt_id'],
                'dc_exam_question_attempt_unique'
            );
        });

        Schema::table('dc_exam_answers', function (Blueprint $table) {
            // Setelah index baru tersedia, index lama aman dihapus.
            $table->dropUnique('dc_exam_question_customer_unique');
        });
    }

    public function down(): void
    {
        Schema::table('dc_exam_answers', function (Blueprint $table) {
            // Pulihkan index lama terlebih dahulu.
            $table->unique(
                ['question_id', 'customer_id'],
                'dc_exam_question_customer_unique'
            );
        });

        Schema::table('dc_exam_answers', function (Blueprint $table) {
            $table->dropUnique('dc_exam_question_attempt_unique');
            $table->dropForeign(['attempt_id']);
            $table->dropColumn('attempt_id');
        });
    }
};
