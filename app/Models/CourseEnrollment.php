<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseEnrollment extends Model
{


    protected $fillable = [
        'course_id',
        'customer_id',
        'student_account_id',
        'amount',
        'status',
        'paid_at',
        'expires_at',
    ];

    protected $casts = [
        'student_account_id' => 'integer',
        'course_id' => 'integer',
        'customer_id' => 'integer',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && (
                $this->expires_at === null
                || $this->expires_at->isFuture()
            );
    }
    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(
            StudentAccount::class,
            'student_account_id'
        );
    }
}
