<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcLearningMaterial extends Model
{
    protected $table = 'dc_learning_materials';

    protected $fillable = [
        'class_id',
        'title',
        'description',
        'video_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    // Relasi ke kelas
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(DcClass::class, 'class_id');
    }

    // Relasi ke daftar file Google Drive
    public function files(): HasMany
    {
        return $this->hasMany(
            DcLearningMaterialFile::class,
            'material_id'
        )->orderBy('sort_order');
    }
}
