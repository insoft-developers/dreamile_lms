<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcExamAnswer extends Model
{
    protected $table = 'dc_exam_answers';

    protected $fillable = [
        'question_id',
        'customer_id',
        'attempt_id',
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
        return $this->belongsTo(DcExamQuestion::class, 'question_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(DcExamAttempt::class, 'attempt_id');
    }
}