<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcAnnouncement extends Model
{
    protected $table = 'dc_announcements';

    protected $fillable = [
        'teacher_id',
        'title',
        'content',
        'target_type',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(
            DcClass::class,
            'dc_announcement_classes',
            'announcement_id',
            'class_id'
        )->withTimestamps();
    }

    public function reads(): HasMany
    {
        return $this->hasMany(DcAnnouncementRead::class, 'announcement_id');
    }
}
