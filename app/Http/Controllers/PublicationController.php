<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\Venue;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::published()->with('venueModel')->get();

        // Tahun (terbaru dulu) -> venue (event_date terbaru dulu) -> paper (published_at terbaru dulu)
        $years = $publications
            ->groupBy('year')
            ->sortKeysDesc()
            ->map(function ($yearPapers, $year) {
                $venues = $yearPapers
                    ->groupBy(fn (Publication $p) => $p->venue_id ?? 'legacy:'.($p->venue['name'] ?? '-'))
                    ->map(function ($papers) {
                        $first = $papers->first();

                        return [
                            'venue'  => $first->venueModel ?? $this->legacyVenue($first),
                            'papers' => $papers->sortByDesc(fn ($p) => $p->published_at?->timestamp ?? 0)->values(),
                        ];
                    })
                    ->sortByDesc(fn ($g) => $g['venue']->event_date?->timestamp ?? PHP_INT_MIN)
                    ->values();

                return ['year' => $year, 'venues' => $venues, 'count' => $yearPapers->count()];
            })
            ->values();

        return view('pages.publications.index', ['years' => $years]);
    }

    /** Venue sementara (tidak disimpan) dari kolom JSON lama untuk paper yang belum punya venue_id. */
    private function legacyVenue(Publication $p): Venue
    {
        $v = $p->venue;
        $name = ($v['name'] ?? '-') !== '-' ? $v['name'] : 'Other publications';

        return new Venue([
            'name' => $name, 'short_name' => $v['short'] ?: null, 'publisher' => $v['publisher'] ?: null,
            'location' => $v['location'] ?: null, 'issn' => $v['issn'] ?: null,
        ]);
    }

    public function show(int $id)
    {
        $paper = Publication::published()->with('venueModel')->find($id);

        if (! $paper) {
            return redirect('/publications');
        }

        return view('pages.publications.show', compact('paper'));
    }
}
