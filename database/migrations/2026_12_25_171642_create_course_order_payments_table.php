<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_order_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_order_id')
                ->constrained('course_orders')
                ->cascadeOnDelete();

            $table->string('payment_method')->default('bank_transfer');

            // Snapshot rekening tujuan
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_name')->nullable();

            $table->string('sender_name')->nullable();
            $table->decimal('amount', 12, 2);

            $table->string('proof_image')->nullable();

            $table->enum('status', [
                'waiting_verification',
                'approved',
                'rejected',
            ])->default('waiting_verification');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_note')->nullable();

            $table->timestamps();

            $table->index(['course_order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_order_payments');
    }
};
