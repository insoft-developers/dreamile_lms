<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseExam extends Model
{
    protected $table = 'dc_course_exams';

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'duration_minutes',
        'passing_score',
        'max_attempts',
        'is_required',
        'shuffle_questions',
        'shuffle_options',
        'show_result',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'course_id' => 'integer',
        'duration_minutes' => 'integer',
        'passing_score' => 'decimal:2',
        'max_attempts' => 'integer',
        'is_required' => 'boolean',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
        'show_result' => 'boolean',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(CourseExamQuestion::class, 'exam_id')
            ->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(CourseExamAttempt::class, 'exam_id');
    }
}
