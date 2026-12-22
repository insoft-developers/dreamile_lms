<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcAssignmentAnswerFile extends Model
{
    protected $table = 'dc_assignment_answer_files';

    protected $fillable = [
        'answer_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function answer(): BelongsTo
    {
        return $this->belongsTo(DcAssignmentAnswer::class, 'answer_id');
    }
}
