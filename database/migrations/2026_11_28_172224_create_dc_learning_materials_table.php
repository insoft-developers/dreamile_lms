
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_learning_materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            $table->string('title', 200);
            $table->text('description')->nullable();

            // Link video pembelajaran
            $table->string('video_url')->nullable();

            // Urutan materi
            $table->unsignedInteger('sort_order')->default(0);

            // Status publikasi
            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index(['class_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_learning_materials');
    }
};
