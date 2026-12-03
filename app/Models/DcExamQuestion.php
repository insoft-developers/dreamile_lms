<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcExamQuestion extends Model
{
    protected $table = 'dc_exam_questions';

    protected $fillable = [
        'exam_id',
        'type',
        'question',
        'question_image',
        'options',
        'option_images',
        'correct_answer',
        'points',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'option_images' => 'array',
        'points' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(DcExam::class, 'exam_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DcExamAnswer::class, 'question_id');
    }
}