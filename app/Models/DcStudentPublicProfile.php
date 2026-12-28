<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcStudentPublicProfile extends Model
{
    protected $table = 'dc_student_public_profiles';

    protected $fillable = [
        'student_account_id',
        'slug',
        'headline',
        'full_name',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'email',
        'phone',
        'photo_path',
        'banner_path',
        'bio',
        'website',
        'linkedin',
        'instagram',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(
            StudentAccount::class,
            'student_account_id'
        );
    }
}