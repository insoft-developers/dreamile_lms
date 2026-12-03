<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcExam extends Model
{
    protected $table = 'dc_exams';

    protected $fillable = [
        'class_id',
        'teacher_id',
        'title',
        'description',
        'start_at',
        'end_at',
        'duration_minutes',
        'max_attempts',
        'max_score',
        'passing_score',
        'shuffle_questions',
        'shuffle_options',
        'show_result',
        'is_published',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'duration_minutes' => 'integer',
        'max_attempts' => 'integer',
        'max_score' => 'decimal:2',
        'passing_score' => 'decimal:2',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
        'show_result' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(DcClass::class, 'class_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(DcExamQuestion::class, 'exam_id')
            ->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(DcExamAttempt::class, 'exam_id');
    }
}