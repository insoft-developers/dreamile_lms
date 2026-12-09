<?php

namespace Database\Seeders;

use App\Models\CourseCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Business & Management',
                'description' => 'Pembelajaran tentang manajemen bisnis, strategi perusahaan, dan pengelolaan organisasi.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Digital Marketing',
                'description' => 'Pembelajaran pemasaran digital, SEO, social media marketing, dan digital advertising.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Pembelajaran teknologi informasi, sistem informasi, jaringan, dan teknologi digital.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Web Development',
                'description' => 'Pembelajaran pengembangan website, pemrograman, database, dan aplikasi web.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Entrepreneurship',
                'description' => 'Pembelajaran kewirausahaan, pengembangan startup, dan pengelolaan usaha.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Leadership & Communication',
                'description' => 'Pembelajaran kepemimpinan, komunikasi, kerja sama tim, dan pengembangan organisasi.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Personal Development',
                'description' => 'Pembelajaran pengembangan diri, produktivitas, dan peningkatan keterampilan.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Pembelajaran keuangan, akuntansi, pengelolaan anggaran, dan analisis keuangan.',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            CourseCategory::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
