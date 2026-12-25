<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('student_account_id')
                ->nullable()
                ->after('customer_id');

            $table->foreign('student_account_id')
                ->references('id')
                ->on('dc_student_accounts')
                ->nullOnDelete();

            $table->unique(
                ['course_id', 'student_account_id'],
                'course_enrollments_course_student_unique'
            );
        });

        // Hubungkan enrollment lama dengan akun LMS yang sesuai.
        DB::statement("
            UPDATE course_enrollments ce
            INNER JOIN dc_student_accounts sa
                ON sa.customer_id = ce.customer_id
            SET ce.student_account_id = sa.id
            WHERE ce.student_account_id IS NULL
        ");

        // customer_id dibuat nullable agar akun LMS tanpa customer
        // tetap dapat memiliki enrollment.
        Schema::table('course_enrollments', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('course_enrollments', function (Blueprint $table) {
            $table->dropUnique(
                'course_enrollments_course_student_unique'
            );

            $table->dropForeign(['student_account_id']);
            $table->dropColumn('student_account_id');
        });

        // customer_id tetap nullable untuk menghindari kegagalan
        // rollback jika sudah ada enrollment tanpa customer.
    }
};
