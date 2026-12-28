<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_student_profile_educations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_account_id')
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            $table->string('institution');
            $table->string('education_level')->nullable();
            $table->string('major')->nullable();
            $table->string('city')->nullable();
            $table->year('start_year')->nullable();
            $table->year('end_year')->nullable();
            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();


            $table->index(
                ['student_account_id', 'sort_order'],
                'dc_sp_edu_acc_sort_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_student_profile_educations');
    }
};
