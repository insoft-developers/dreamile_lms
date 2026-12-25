<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseOrder extends Model
{
    protected $fillable = [
        'order_number',
        'student_account_id',
        'course_id',
        'course_price',
        'discount_amount',
        'total_amount',
        'status',
        'expires_at',
        'paid_at',
    ];

    protected $casts = [
        'student_account_id' => 'integer',
        'course_id' => 'integer',
        'course_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(
            StudentAccount::class,
            'student_account_id'
        );
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            CourseOrderPayment::class,
            'course_order_id'
        );
    }
}
