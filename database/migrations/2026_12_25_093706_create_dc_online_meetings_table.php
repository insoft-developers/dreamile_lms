<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dc_online_meetings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('dc_classes')
                ->cascadeOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            // zoom, google_meet, microsoft_teams, other
            $table->string('platform', 30)->default('other');

            $table->text('meeting_url');

            // Jadwal pertemuan
            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);

            // scheduled, ongoing, completed, cancelled
            $table->string('status', 20)->default('scheduled');

            // Waktu aktual pertemuan
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();

            $table->timestamps();

            $table->index(['class_id', 'scheduled_at']);
            $table->index(['teacher_id', 'scheduled_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dc_online_meetings');
    }
};
