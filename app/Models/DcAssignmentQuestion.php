<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcAssignmentQuestion extends Model
{
    protected $table = 'dc_assignment_questions';

    protected $fillable = [
        'assignment_id',
        'type',
        'question',
        'question_image',
        'options',
        'option_images',
        'correct_answer',
        'points',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'option_images' => 'array',
        'points' => 'decimal:2',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(DcAssignment::class, 'assignment_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DcAssignmentAnswer::class, 'question_id');
    }
}
