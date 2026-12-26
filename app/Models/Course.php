<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'category_id',
        'teacher_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'detail_image',
        'list_image',
        'what_you_learn',
        'price',
        'discount_price',
        'level',
        'language',
        'access_duration_months',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'access_duration_months' => 'integer',
        'sort_order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi Kategori
    |--------------------------------------------------------------------------
    */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Dosen
    |--------------------------------------------------------------------------
    */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Section / Bab
    |--------------------------------------------------------------------------
    */
    public function sections(): HasMany
    {
        return $this->hasMany(CourseSection::class)
            ->orderBy('sort_order');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Enrollment
    |--------------------------------------------------------------------------
    */
    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Review
    |--------------------------------------------------------------------------
    */
    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Harga Setelah Diskon
    |--------------------------------------------------------------------------
    */
    public function getEffectivePriceAttribute(): float
    {
        if (
            $this->discount_price !== null &&
            (float) $this->discount_price < (float) $this->price
        ) {
            return (float) $this->discount_price;
        }

        return (float) $this->price;
    }

    /*
    |--------------------------------------------------------------------------
    | Rating Rata-rata
    |--------------------------------------------------------------------------
    */
    public function getAverageRatingAttribute(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Jumlah Review
    |--------------------------------------------------------------------------
    */
    public function getTotalReviewsAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(CourseOrder::class);
    }

    /*
|--------------------------------------------------------------------------
| Relasi Ujian Kursus
|--------------------------------------------------------------------------
*/
    public function exams(): HasMany
    {
        return $this->hasMany(CourseExam::class, 'course_id')
            ->orderBy('sort_order');
    }
}
