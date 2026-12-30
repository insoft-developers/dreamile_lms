<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_announcement_reads', function (Blueprint $table) {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('dc_announcements')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['announcement_id', 'customer_id'],
                'announcement_customer_unique'
            );

            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_announcement_reads');
    }
};
