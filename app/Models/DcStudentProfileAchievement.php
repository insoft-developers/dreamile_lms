<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcStudentProfileAchievement extends Model
{
    protected $table = 'dc_student_profile_achievements';

    protected $fillable = [
        'student_account_id',
        'achievement_name',
        'organizer',
        'achievement_date',
        'level',
        'description',
        'file_path',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'achievement_date' => 'date',
        'sort_order' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(
            StudentAccount::class,
            'student_account_id'
        );
    }
}
