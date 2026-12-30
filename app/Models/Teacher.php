<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Teacher extends Authenticatable
{
    protected $table = 'teachers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'nip',
        'specialization',
        'education',
        'bio',
        'photo_profile',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(DcAssignment::class, 'teacher_id');
    }

    public function exams()
    {
        return $this->hasMany(DcExam::class, 'teacher_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function onlineMeetings(): HasMany
    {
        return $this->hasMany(DcOnlineMeeting::class, 'teacher_id');
    }

    public function classes()
    {
        return $this->hasMany(DcClass::class, 'teacher_id');
    }
}
