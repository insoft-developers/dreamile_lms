<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcAssignmentAttempt extends Model
{
    protected $table = 'dc_assignment_attempts';

    protected $fillable = [
        'assignment_id',
        'customer_id',
        'attempt_number',
        'status',
        'started_at',
        'submitted_at',
        'is_late',
        'total_score',
        'teacher_feedback',
        'graded_at',
    ];

    protected $casts = [
        'attempt_number' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_late' => 'boolean',
        'total_score' => 'decimal:2',
        'graded_at' => 'datetime',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(DcAssignment::class, 'assignment_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DcAssignmentAnswer::class, 'attempt_id');
    }
}
