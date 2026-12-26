<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseExamQuestion extends Model
{
    protected $table = 'dc_course_exam_questions';

    protected $fillable = [
        'exam_id',
        'question',
        'question_type',
        'points',
        'explanation',
        'sort_order',
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'points' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(CourseExam::class, 'exam_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(CourseExamOption::class, 'question_id')
            ->orderBy('sort_order');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CourseExamAnswer::class, 'question_id');
    }
}
