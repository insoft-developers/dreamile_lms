<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcAssignmentAnswer extends Model
{
    protected $table = 'dc_assignment_answers';

    protected $fillable = [
        'question_id',
        'attempt_id',
        'customer_id',
        'answer_text',
        'answer_image',
        'score',
        'teacher_feedback',
        'submitted_at',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(DcAssignmentQuestion::class, 'question_id');
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(DcAssignmentAttempt::class, 'attempt_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(DcAssignmentAnswerFile::class, 'answer_id');
    }
}
