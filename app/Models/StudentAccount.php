<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentAccount extends Authenticatable
{
    protected $table = 'dc_student_accounts';

    protected $fillable = [
        'customer_id',
        'name',
        'account_type',
        'email',
        'password',
        'is_active',
        'last_login_at',

        // Profil akun general
        'phone_number',
        'full_address',
        'photo_profile',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->customer?->fullname
            ?? $this->name
            ?? 'Pengguna LMS';
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(
            CourseEnrollment::class,
            'student_account_id'
        );
    }

    public function orders(): HasMany
    {
        return $this->hasMany(
            CourseOrder::class,
            'student_account_id'
        );
    }

    public function publicProfile(): HasOne
    {
        return $this->hasOne(
            DcStudentPublicProfile::class,
            'student_account_id'
        );
    }

    public function profileEducations(): HasMany
    {
        return $this->hasMany(
            DcStudentProfileEducation::class,
            'student_account_id'
        )->orderBy('sort_order');
    }


    public function profileExperiences(): HasMany
    {
        return $this->hasMany(
            DcStudentProfileExperience::class,
            'student_account_id'
        )->orderBy('sort_order');
    }

    public function profileSkills(): HasMany
    {
        return $this->hasMany(
            DcStudentProfileSkill::class,
            'student_account_id'
        )->orderBy('sort_order');
    }

    public function profileCertificates(): HasMany
    {
        return $this->hasMany(
            DcStudentProfileCertificate::class,
            'student_account_id'
        )->orderBy('sort_order');
    }

    public function profileAchievements(): HasMany
    {
        return $this->hasMany(
            DcStudentProfileAchievement::class,
            'student_account_id'
        )->orderBy('sort_order');
    }
}
