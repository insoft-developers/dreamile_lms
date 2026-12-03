<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DcClassStudent extends Model
{
    protected $table = 'dc_class_students';

    protected $fillable = [
        'class_id',
        'customer_id',
        'status',
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
        ];
    }

    // Relasi ke kelas
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(DcClass::class, 'class_id');
    }

    // Relasi ke data mahasiswa CRM
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Daftar mahasiswa yang terdaftar di kelas
    public function students(): HasMany
    {
        return $this->hasMany(DcClassStudent::class, 'class_id');
    }
}
