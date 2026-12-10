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
            return mb_strtoupper(mb_substr($this->short_name, 0, 6));
        }

        return mb_strtoupper(collect(preg_split('/\s+/', trim((string) $this->name)))
            ->filter()->take(3)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    }
}
