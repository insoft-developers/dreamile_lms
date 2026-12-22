<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcExamAttempt extends Model
{
    protected $table = 'dc_exam_attempts';

    protected $fillable = [
        'exam_id',
        'customer_id',
        'attempt_number',
        'started_at',
        'finished_at',
        'total_score',
        'status',
        'expires_at',
        'question_order',
        'option_order',
    ];

    protected $casts = [
        'attempt_number' => 'integer',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'total_score' => 'decimal:2',
        'expires_at' => 'datetime',
        'question_order' => 'array',
        'option_order' => 'array',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(DcExam::class, 'exam_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DcExamAnswer::class, 'attempt_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(DcExamViolation::class, 'attempt_id');
    }
}
