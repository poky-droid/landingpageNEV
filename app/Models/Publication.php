<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Support\Media;

class Publication extends Model
{
    /** Kategori filter di halaman /publications: key => [label, warna pill] */
    public const CATEGORIES = [
        'network-security' => ['Network Security', 'pill-blue'],
        'machine-learning' => ['Machine Learning', 'pill-teal'],
        'networking'       => ['Networking', 'pill-blue'],
        'web-dev'          => ['Web Development', 'pill-cyan'],
        'data-science'     => ['Data Science', 'pill-emerald'],
        'iot'              => ['IoT & Embedded', 'pill-purple'],
        'others'           => ['Others', 'pill-indigo'],
    ];

    protected $fillable = [
        'title', 'year', 'published_at', 'document_type', 'category', 'topic',
        'peer_reviewed', 'peer_review_status', 'authors', 'affiliations', 'venue',
        'venue_id', 'abstract', 'keywords', 'doi', 'publisher_url', 'citation', 'research_group',
        'license', 'pages', 'contributions', 'references', 'thumbnail', 'poster_image', 'poster_file', 'pdf_file',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at'  => 'date',
            'peer_reviewed' => 'boolean',
            'is_published'  => 'boolean',
            'authors'       => 'array',
            'affiliations'  => 'array',
            'venue'         => 'array',
            'keywords'      => 'array',
            'contributions' => 'array',
            'references'    => 'array',
        ];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    /*
     * Accessor di bawah menjaga view lama (yang memakai $paper['badge_type'],
     * $paper['doi_url'], dst.) tetap jalan tanpa harus menulis ulang Blade-nya.
     */

    public function venueModel(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    /**
     * $paper['venue'] untuk halaman detail: ambil dari relasi Venue kalau ada,
     * fallback ke kolom JSON lama.
     */
    public function getVenueAttribute($value): array
    {
        $defaults = ['name' => '-', 'short' => '', 'issn' => '', 'location' => '', 'date' => '', 'publisher' => ''];

        if ($this->venue_id && ($v = $this->venueModel)) {
            return array_merge($defaults, array_filter([
                'name'      => $v->name,
                'short'     => $v->short_name,
                'issn'      => $v->issn,
                'location'  => $v->location,
                'date'      => $v->event_date?->translatedFormat('j F Y'),
                'publisher' => $v->publisher,
            ], fn ($x) => $x !== null && $x !== ''));
        }

        $venue = is_array($value) ? $value : (json_decode($value ?? '', true) ?: []);

        return array_merge($defaults, array_filter($venue, fn ($x) => $x !== null));
    }

    public function getBadgeTypeAttribute(): string
    {
        return mb_strtoupper($this->document_type ?? '');
    }

    public function getPublicationYearAttribute(): ?int
    {
        return $this->year;
    }

    public function getDateAttribute(): string
    {
        return $this->published_at?->translatedFormat('M Y') ?? (string) $this->year;
    }

    public function getDoiUrlAttribute(): ?string
    {
        if (! $this->doi) {
            return $this->publisher_url;
        }

        return str_starts_with($this->doi, 'http') ? $this->doi : 'https://doi.org/' . $this->doi;
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category][0] ?? 'Others';
    }

    public function getPosterImageUrlAttribute(): ?string
    {
        return Media::url($this->poster_image);
    }

    public function getPosterFileUrlAttribute(): ?string
    {
        return Media::url($this->poster_file);
    }

    public function getCategoryPillAttribute(): string
    {
        return self::CATEGORIES[$this->category][1] ?? 'pill-indigo';
    }

    /** "Nama 1, Nama 2, dkk." untuk kartu daftar */
    public function getAuthorsShortAttribute(): string
    {
        $names = collect($this->authors ?? [])->pluck('name')->filter()->values();

        return $names->take(2)->implode(', ') . ($names->count() > 2 ? ', dkk.' : '');
    }

    public function getThumbnailUrlAttribute(): string
    {
        return Media::url($this->thumbnail, asset('images/brand/nev-mark-lg.png'));
    }

    public function getPdfUrlAttribute(): ?string
    {
        return Media::url($this->pdf_file);
    }
}
