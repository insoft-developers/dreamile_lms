<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
