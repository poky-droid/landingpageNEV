<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Modul extends Model
{
    protected $table = 'modul';

    protected $fillable = [
        'nama_modul', 'deskripsi', 'anggota_id', 'divisi_id', 'level', 'cover',
        'url_eksternal', 'is_published', 'urutan',
    ];

    protected static function booted(): void
    {
        // statistik beranda di-cache (HomeController) -> segarkan saat data berubah
        static::saved(fn () => Cache::forget('home-stats'));
        static::deleted(fn () => Cache::forget('home-stats'));
    }

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }

    public function konten()
    {
        return $this->hasMany(ModulKonten::class)->orderBy('urutan');
    }

    public function anggotaAkses()
    {
        return $this->belongsToMany(Anggota::class, 'modul_anggota');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover);
    }

    /** Link utama kartu modul: artikel eksternal (Medium) jika ada, kalau tidak halaman detail */
    public function getLinkAttribute(): string
    {
        return $this->url_eksternal ?: url('/modules/' . $this->id);
    }
}
