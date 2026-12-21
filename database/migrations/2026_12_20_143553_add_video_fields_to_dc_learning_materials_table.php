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
        Schema::table('dc_learning_materials', function (Blueprint $table) {
            $table->string('video_provider', 20)
                ->nullable()
                ->after('video_url');

            $table->string('video_id', 100)
                ->nullable()
                ->after('video_provider');

            $table->string('video_status', 20)
                ->nullable()
                ->after('video_id');
        });
    }

    public function down(): void
    {
        Schema::table('dc_learning_materials', function (Blueprint $table) {
            $table->dropColumn([
                'video_provider',
                'video_id',
                'video_status',
            ]);
        });
    }
};
