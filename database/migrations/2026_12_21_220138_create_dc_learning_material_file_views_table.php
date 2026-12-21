<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_learning_material_file_views', function (Blueprint $table) {
            $table->id();

            $table->foreignId('file_id')
                ->constrained('dc_learning_material_files')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->unsignedInteger('view_count')->default(0);

            $table->timestamp('first_viewed_at')->nullable();
            $table->timestamp('last_viewed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['file_id', 'customer_id'],
                'file_customer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_learning_material_file_views');
    }
};