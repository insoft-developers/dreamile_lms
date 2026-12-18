<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseLesson extends Model
{
    protected $fillable = [
        'course_section_id',
        'title',
        'type',
        'content',
        'video_url',
        'file_path',
        'duration_minutes',
        'is_preview',
        'sort_order',
    ];

    protected $casts = [
        'course_section_id' => 'integer',
        'duration_minutes' => 'integer',
        'is_preview' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            CourseSection::class,
            'course_section_id'
        );
    }
}
