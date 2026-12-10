<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $fillable = ['name', 'short_name', 'publisher', 'location', 'event_date', 'issn', 'url', 'image'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }

    /** Inisial untuk kotak fallback: short_name, atau huruf pertama tiap kata nama venue. */
    public function getInitialsAttribute(): string
    {
        if ($this->short_name) {
            $short = trim($this->short_name);
            // Pendek -> utuh; panjang berspasi (mis. "IITS 2026") -> kata pertama saja.
            if (mb_strlen($short) > 6 && str_contains($short, ' ')) {
                $short = strtok($short, ' ');
            }

            return mb_strtoupper(mb_substr($short, 0, 6));
        }

        return mb_strtoupper(collect(preg_split('/\s+/', trim((string) $this->name)))
            ->filter()->take(3)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    }
}
