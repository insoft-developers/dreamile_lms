<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        

        Schema::create('dc_student_profile_experiences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_account_id')
                ->constrained('dc_student_accounts')
                ->cascadeOnDelete();

            $table->string('position');
            $table->string('company');
            $table->string('employment_type')->nullable();
            $table->string('location')->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);

            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();

            $table->index(
                ['student_account_id', 'sort_order'],
                'dc_sp_exp_acc_sort_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_student_profile_experiences');
    }
};
