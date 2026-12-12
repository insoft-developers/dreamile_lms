<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('thumbnail_image')
                ->nullable()
                ->after('image');

            $table->string('list_image')
                ->nullable()
                ->after('thumbnail_image');

            $table->string('detail_image')
                ->nullable()
                ->after('list_image');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn([
                'thumbnail_image',
                'list_image',
                'detail_image',
            ]);
        });
    }
};
