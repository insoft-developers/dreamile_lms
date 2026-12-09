<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'category_id',
        'teacher_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'status',
        'sort_order',
    ];

    public function category():BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function teacher():BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}