<?php

namespace App\Support;

use App\Models\Publication;
use App\Models\Venue;
use Illuminate\Support\Carbon;

class VenueBackfill
{
    /** @return int jumlah publikasi yang diberi venue_id */
    public static function run(): int
    {
        $count = 0;

        Publication::query()->whereNull('venue_id')->whereNotNull('venue')->each(function (Publication $p) use (&$count) {
            $raw = json_decode($p->getRawOriginal('venue') ?? '', true);
            $name = trim((string) ($raw['name'] ?? ''));

            if (! is_array($raw) || $name === '' || $name === '-') {
                return;
            }

            $venue = Venue::firstOrCreate(
                ['name' => $name],
                [
                    'short_name' => ($raw['short'] ?? '') ?: null,
                    'publisher'  => ($raw['publisher'] ?? '') ?: null,
                    'location'   => ($raw['location'] ?? '') ?: null,
                    'issn'       => ($raw['issn'] ?? '') ?: null,
                    'event_date' => self::parseDate($raw['date'] ?? null),
                ]
            );

            $p->forceFill(['venue_id' => $venue->id])->saveQuietly();
            $count++;
        });

        return $count;
    }

    private static function parseDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
