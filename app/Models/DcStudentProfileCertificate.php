<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcStudentProfileCertificate extends Model
{
    protected $table = 'dc_student_profile_certificates';

    protected $fillable = [
        'student_account_id',
        'certificate_name',
        'issuer',
        'issue_date',
        'expiry_date',
        'credential_number',
        'credential_url',
        'file_path',
        'description',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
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
