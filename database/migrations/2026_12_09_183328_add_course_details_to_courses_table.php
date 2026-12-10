
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {

            // Gambar utama untuk halaman detail course
            $table->string('detail_image')
                ->nullable()
                ->after('thumbnail');

            // Harga course
            $table->decimal('price', 12, 2)
                ->default(0)
                ->after('detail_image');

            // Harga diskon
            $table->decimal('discount_price', 12, 2)
                ->nullable()
                ->after('price');

            // Informasi yang akan dipelajari (HTML)
            $table->longText('what_you_learn')
                ->nullable()
                ->after('description');

            // Tingkat kesulitan
            $table->string('level', 30)
                ->default('beginner')
                ->after('discount_price');

            // Bahasa pembelajaran
            $table->string('language', 50)
                ->default('Indonesia')
                ->after('level');

            // Masa akses mahasiswa dalam bulan
            $table->unsignedSmallInteger('access_duration_months')
                ->default(6)
                ->after('language');

        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {

            $table->dropColumn([
                'detail_image',
                'price',
                'discount_price',
                'what_you_learn',
                'level',
                'language',
                'access_duration_months',
            ]);

        });
    }
};
