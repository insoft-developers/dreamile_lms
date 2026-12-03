<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE dc_class_schedules
            MODIFY day_of_week TINYINT UNSIGNED NOT NULL DEFAULT 1
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE dc_class_schedules
            MODIFY day_of_week TINYINT(1) UNSIGNED NOT NULL DEFAULT 1
        ");
    }
};