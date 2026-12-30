<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_announcement_classes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('dc_announcements')
                ->cascadeOnDelete();

            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['announcement_id', 'class_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_announcement_classes');
    }
};
