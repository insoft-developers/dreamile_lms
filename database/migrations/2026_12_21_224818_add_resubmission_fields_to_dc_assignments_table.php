
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dc_assignments', function (Blueprint $table) {
            $table->boolean('allow_resubmission')
                ->default(false)
                ->after('is_published');

            $table->unsignedInteger('max_attempts')
                ->nullable()
                ->after('allow_resubmission');
        });
    }

    public function down(): void
    {
        Schema::table('dc_assignments', function (Blueprint $table) {
            $table->dropColumn([
                'allow_resubmission',
                'max_attempts',
            ]);
        });
    }
};
