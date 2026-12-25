<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcClass extends Model
{
    protected $table = 'dc_classes';

    protected $fillable = [
        'teacher_id',
        'code',
        'name',
        'image',
        'description',
        'semester',
        'academic_year',
        'quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(DcClassStudent::class, 'class_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(DcAssignment::class, 'class_id');
    }

    public function exams()
    {
        return $this->hasMany(DcExam::class, 'class_id');
    }

    public function activeStudents(): HasMany
    {
        return $this->hasMany(DcClassStudent::class, 'class_id')
            ->where('status', 'active');
    }

    public function onlineMeetings(): HasMany
    {
        return $this->hasMany(DcOnlineMeeting::class, 'class_id');
    }
}
