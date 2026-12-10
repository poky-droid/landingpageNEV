<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        'nama', 'nim', 'jurusan', 'angkatan', 'foto', 'password', 'bio', 'link_profil',
        'divisi_id', 'jabatan_id', 'departemen_id', 'urutan', 'is_active',
    ];

    protected static function booted(): void
    {
        // statistik beranda di-cache (HomeController) -> segarkan saat data berubah
        static::saved(fn () => Cache::forget('home-stats'));
        static::deleted(fn () => Cache::forget('home-stats'));
    }

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'password' => 'hashed'];
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function modul()
    {
        return $this->hasMany(Modul::class);
    }

    public function aksesModul()
    {
        return $this->belongsToMany(Modul::class, 'modul_anggota');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return Media::url($this->foto);
    }

    /** "Rio Adi Setiono" -> "RAS" (maks 3 huruf) untuk placeholder foto */
    public function getInisialAttribute(): string
    {
        return Str::of($this->nama)->explode(' ')->filter()
            ->map(fn ($w) => mb_strtoupper(mb_substr(preg_replace('/[^\pL]/u', '', $w), 0, 1)))
            ->filter()->take(3)->implode('');
    }
}
