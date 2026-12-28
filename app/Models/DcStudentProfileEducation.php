<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcStudentProfileEducation extends Model
{
    protected $table = 'dc_student_profile_educations';

    protected $fillable = [
        'student_account_id',
        'institution',
        'education_level',
        'major',
        'city',
        'start_year',
        'end_year',
        'description',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'start_year' => 'integer',
        'end_year' => 'integer',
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
