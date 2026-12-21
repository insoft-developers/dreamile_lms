<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class BunnyStreamService
{
    private string $libraryId;
    private string $apiKey;

    public function __construct()
    {
        $this->libraryId = (string) config('services.bunny.stream_library_id');
        $this->apiKey = (string) config('services.bunny.stream_api_key');

        if ($this->libraryId === '' || $this->apiKey === '') {
            throw new RuntimeException(
                'Konfigurasi Bunny Stream belum lengkap.'
            );
        }
    }

    /**
     * Membuat video dan kredensial upload TUS.
     */
    public function createUpload(string $title): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'AccessKey' => $this->apiKey,
            ])
            ->timeout(30)
            ->post(
                "https://video.bunnycdn.com/library/{$this->libraryId}/videos",
                ['title' => $title]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal membuat video Bunny: ' . $response->body()
            );
        }

        $videoId = $response->json('guid');

        if (!$videoId) {
            throw new RuntimeException(
                'Bunny tidak mengembalikan Video ID.'
            );
        }

        // Signature berlaku 24 jam.
        $expirationTime = time() + 86400;

        $signature = hash(
            'sha256',
            $this->libraryId .
                $this->apiKey .
                $expirationTime .
                $videoId
        );

        return [
            'video_id' => $videoId,
            'library_id' => $this->libraryId,
            'expiration_time' => $expirationTime,
            'signature' => $signature,
            'embed_url' => "https://player.mediadelivery.net/embed/{$this->libraryId}/{$videoId}",
        ];
    }

    /**
     * Mengambil informasi video dari Bunny.
     */
    public function getVideo(string $videoId): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'AccessKey' => $this->apiKey,
            ])
            ->timeout(30)
            ->get(
                "https://video.bunnycdn.com/library/{$this->libraryId}/videos/{$videoId}"
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal mengambil status video Bunny: ' . $response->body()
            );
        }

        return $response->json();
    }

    public function getSignedThumbnailUrl(
        string $videoId,
        int $expiresIn = 3600
    ): string {
        $cdnHostname = (string) config('services.bunny.stream_cdn_hostname');
        $cdnTokenKey = (string) config('services.bunny.cdn_token_key');

        if ($cdnHostname === '' || $cdnTokenKey === '') {
            throw new RuntimeException('Konfigurasi Bunny CDN Token belum lengkap.');
        }

        $expires = time() + $expiresIn;

        $path = '/' . $videoId . '/thumbnail.jpg';

        // Advanced Token Authentication: HMAC-SHA256
        $hash = hash_hmac(
            'sha256',
            $path . $expires,
            $cdnTokenKey,
            true
        );

        $token = 'HS256-' . rtrim(
            strtr(base64_encode($hash), '+/', '-_'),
            '='
        );

        return 'https://' . $cdnHostname . $path
            . '?token=' . $token
            . '&expires=' . $expires;
    }
}
