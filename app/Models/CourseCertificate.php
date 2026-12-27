<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseCertificate extends Model
{
    protected $table = 'dc_course_certificates';

    protected $fillable = [
        'enrollment_id',
        'student_account_id',
        'course_id',
        'certificate_number',
        'recipient_name',
        'course_title',
        'issued_at',
    ];

    protected $casts = [
        'enrollment_id' => 'integer',
        'student_account_id' => 'integer',
        'course_id' => 'integer',
        'issued_at' => 'datetime',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(CourseEnrollment::class, 'enrollment_id');
    }

    public function studentAccount(): BelongsTo
    {
        return $this->belongsTo(StudentAccount::class, 'student_account_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
