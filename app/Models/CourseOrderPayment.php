<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseOrderPayment extends Model
{
    protected $fillable = [
        'course_order_id',
        'payment_method',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'sender_name',
        'amount',
        'proof_image',
        'status',
        'verified_by',
        'verified_at',
        'rejection_note',
    ];

    protected $casts = [
        'course_order_id' => 'integer',
        'verified_by' => 'integer',
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(
            CourseOrder::class,
            'course_order_id'
        );
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }
}
