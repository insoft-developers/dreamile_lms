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
        'video_provider',
        'video_id',
        'thumbnail_path',
        'video_status',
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

    /** URL thumbnail prioritas: upload dosen, Bunny, lalu YouTube. */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (filled($this->thumbnail_path)) {
            return asset('storage/' . ltrim($this->thumbnail_path, '/'));
        }

        if (
            $this->video_provider === 'bunny' &&
            $this->video_status === 'ready' &&
            filled($this->video_id)
        ) {
            return app(\App\Services\BunnyStreamService::class)
                ->getSignedThumbnailUrl($this->video_id);
        }
        if ($this->video_provider === 'youtube' && filled($this->video_url)) {
            $host = strtolower(parse_url($this->video_url, PHP_URL_HOST) ?? '');
            $path = trim(parse_url($this->video_url, PHP_URL_PATH) ?? '', '/');
            $videoId = null;

            if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
                $videoId = explode('/', $path)[0] ?? null;
            } elseif (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
                parse_str(parse_url($this->video_url, PHP_URL_QUERY) ?? '', $query);
                $videoId = $query['v'] ?? null;
                if (!$videoId && preg_match('~^(?:embed|shorts|live)/([^/?]+)~', $path, $matches)) {
                    $videoId = $matches[1];
                }
            }

            if ($videoId && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                return 'https://img.youtube.com/vi/' . $videoId . '/hqdefault.jpg';
            }
        }

        return null;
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
