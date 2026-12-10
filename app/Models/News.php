<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'judul', 'deskripsi', 'gambar', 'anggota_id', 'kategori', 'penulis', 'lead_text', 'quote',
        'tags', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return ['tags' => 'array', 'is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeTerbaru(Builder $q): Builder
    {
        return $q->orderByRaw('COALESCE(published_at, created_at) DESC');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function konten()
    {
        return $this->hasMany(NewsKonten::class, 'news_id')->orderBy('urutan');
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class);
    }

    public function getPenulisLabelAttribute(): string
    {
        return $this->penulis ?: ($this->anggota?->nama ?? 'Tim NEV');
    }

    public function getGambarUrlAttribute(): string
    {
        return Media::url($this->gambar, asset('images/brand/og-image.jpg'));
    }

    public function getTanggalAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }

    public function getTanggalFormatAttribute(): string
    {
        return $this->tanggal?->translatedFormat('d M Y') ?? '';
    }

    public function getRingkasanAttribute(): string
    {
        return Str::limit(strip_tags($this->lead_text ?: $this->deskripsi ?: ''), 160);
    }

    public function getReadTimeLabelAttribute(): string
    {
        return $this->read_time . ' min read';
    }

    public function getReadTimeAttribute(): int
    {
        $text = $this->deskripsi . ' ' . $this->konten->where('tipe', 'text')->pluck('isi_text')->implode(' ');
        return max(1, (int) ceil(str_word_count(strip_tags($text)) / 200));
    }
}
