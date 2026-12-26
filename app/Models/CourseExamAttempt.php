<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseExamAttempt extends Model
{
    protected $table = 'dc_course_exam_attempts';

    protected $fillable = [
        'exam_id',
        'student_account_id',
        'status',
        'score',
        'is_passed',
        'started_at',
        'expires_at',
        'submitted_at',
        'graded_at',
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'student_account_id' => 'integer',
        'score' => 'decimal:2',
        'is_passed' => 'boolean',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(CourseExam::class, 'exam_id');
    }

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(StudentAccount::class, 'student_account_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CourseExamAnswer::class, 'attempt_id');
    }
}
