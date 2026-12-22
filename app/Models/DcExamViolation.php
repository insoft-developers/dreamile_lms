<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcExamViolation extends Model
{
    protected $table = 'dc_exam_violations';

    public $timestamps = false;

    protected $fillable = [
        'attempt_id',
        'type',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(DcExamAttempt::class, 'attempt_id');
    }
}