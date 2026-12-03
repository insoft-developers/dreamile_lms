
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_learning_material_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('material_id')
                ->constrained('dc_learning_materials')
                ->cascadeOnDelete();

            // Judul dokumen
            $table->string('title', 200);

            // Link Google Drive
            $table->text('drive_url');

            // PDF, XLSX, DOCX, PPTX, dan lainnya
            $table->string('file_type', 30)->nullable();

            // Urutan dokumen
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index('material_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_learning_material_files');
    }
};
