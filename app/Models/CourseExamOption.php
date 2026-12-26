<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseExamOption extends Model
{
    protected $table = 'dc_course_exam_options';

    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'sort_order',
    ];

    protected $casts = [
        'question_id' => 'integer',
        'is_correct' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(CourseExamQuestion::class, 'question_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CourseExamAnswer::class, 'selected_option_id');
    }
}
