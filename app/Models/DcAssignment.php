<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcAssignment extends Model
{
    protected $table = 'dc_assignments';

    protected $fillable = [
        'class_id',
        'teacher_id',
        'title',
        'description',
        'type',
        'duration_minutes',
        'start_at',
        'deadline_at',
        'max_score',
        'is_published',
        'allow_resubmission',
        'max_attempts',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'deadline_at' => 'datetime',
        'max_score' => 'decimal:2',
        'is_published' => 'boolean',
        'allow_resubmission' => 'boolean',
        'max_attempts' => 'integer',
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
        return $this->hasMany(DcAssignmentQuestion::class, 'assignment_id')
            ->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(DcAssignmentAttempt::class, 'assignment_id');
    }
}
