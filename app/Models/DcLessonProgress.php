<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcLessonProgress extends Model
{
    protected $table = 'dc_lesson_progress';

    protected $fillable = [
        'student_account_id',
        'course_lesson_id',
        'completed_at',
    ];

    protected $casts = [
        'student_account_id' => 'integer',
        'course_lesson_id' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(
            StudentAccount::class,
            'student_account_id'
        );
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(
            CourseLesson::class,
            'course_lesson_id'
        );
    }
}
