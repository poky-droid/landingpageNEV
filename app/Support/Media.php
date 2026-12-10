<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Satu pintu untuk file upload (foto anggota, cover news/modul, PDF publikasi).
 *
 * MEDIA_DISK=public  -> storage lokal (php artisan storage:link)
 * MEDIA_DISK=s3      -> MinIO/S3. Jika bucket privat (MEDIA_PRIVATE=true) URL
 *                       ditandatangani & di-cache 6 jam, jadi tidak dihitung ulang
 *                       tiap request dan browser tetap bisa meng-cache gambar.
 */
class Media
{
    public static function disk(): string
    {
        return config('filesystems.media_disk', 'public');
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }
        if (preg_match('#^(https?:)?//#', $path) || str_starts_with($path, '/images/')) {
            return $path;
        }

        $disk = self::disk();

        if (config("filesystems.disks.$disk.driver") === 's3' && config('filesystems.media_private')) {
            return Cache::remember("media-url:$disk:$path", now()->addHours(6), function () use ($disk, $path) {
                try {
                    return Storage::disk($disk)->temporaryUrl($path, now()->addHours(7));
                } catch (\Throwable) {
                    return Storage::disk($disk)->url($path);
                }
            });
        }

        return Storage::disk($disk)->url($path);
    }
}
