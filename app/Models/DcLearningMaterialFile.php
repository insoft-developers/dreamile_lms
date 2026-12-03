<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DcLearningMaterialFile extends Model
{
    protected $table = 'dc_learning_material_files';

    protected $fillable = [
        'material_id',
        'title',
        'drive_url',
        'file_type',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // Relasi ke materi
    public function material(): BelongsTo
    {
        return $this->belongsTo(
            DcLearningMaterial::class,
            'material_id'
        );
    }
}
