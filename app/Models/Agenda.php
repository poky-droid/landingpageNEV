<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agenda';

    public const KATEGORI = [
        'workshop'  => 'Workshop & Expo',
        'pelatihan' => 'Training & Retreat',
        'event'     => 'Events / Study Visits',
    ];

    protected $fillable = ['judul', 'label', 'kategori', 'tanggal', 'waktu', 'lokasi', 'news_id', 'is_published'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
