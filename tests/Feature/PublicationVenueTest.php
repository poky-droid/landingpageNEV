<?php

use App\Models\Publication;
use App\Models\Venue;
use App\Support\VenueBackfill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/** Data dummy HANYA untuk tes (bukan seeder produksi). */
function dummyPaper(array $over = []): int
{
    return DB::table('publications')->insertGetId(array_merge([
        'title' => 'Dummy Paper', 'year' => 2026, 'published_at' => '2026-03-01',
        'document_type' => 'Conference Paper', 'category' => 'others',
        'abstract' => 'Dummy abstract.', 'is_published' => 1,
        'authors' => json_encode([['name' => 'Penulis Satu'], ['name' => 'Penulis Dua'], ['name' => 'Penulis Tiga']]),
        'created_at' => now(), 'updated_at' => now(),
    ], $over));
}

it('migrasi data membuat venue dari JSON lama dan mengisi venue_id', function () {
    $a = dummyPaper(['venue' => json_encode(['name' => 'Dummy Conf 2026', 'short' => 'DC26', 'issn' => '1234', 'location' => 'Kota X', 'date' => '12 March 2026', 'publisher' => 'Penerbit Y'])]);
    $b = dummyPaper(['title' => 'Paper B', 'venue' => json_encode(['name' => 'Dummy Conf 2026'])]);
    $c = dummyPaper(['title' => 'Tanpa venue', 'venue' => null]);

    expect(VenueBackfill::run())->toBe(2);

    expect(Venue::count())->toBe(1);
    $v = Venue::first();
    expect($v->short_name)->toBe('DC26')
        ->and($v->event_date->toDateString())->toBe('2026-03-12')
        ->and(Publication::find($a)->venue_id)->toBe($v->id)
        ->and(Publication::find($b)->venue_id)->toBe($v->id)
        ->and(Publication::find($c)->venue_id)->toBeNull();

    // kolom JSON lama tetap ada, dan accessor memakai relasi
    expect(DB::table('publications')->find($a)->venue)->not->toBeNull()
        ->and(Publication::find($a)['venue']['name'])->toBe('Dummy Conf 2026')
        ->and(Publication::find($a)['venue']['location'])->toBe('Kota X');
    // fallback ke JSON saat belum ada venue_id
    expect(Publication::find($c)['venue']['name'])->toBe('-');
});

it('menghapus venue tidak menghapus publikasi (nullOnDelete)', function () {
    $v = Venue::create(['name' => 'Temp']);
    $id = dummyPaper(['venue_id' => $v->id]);
    $v->delete();
    expect(Publication::find($id)->venue_id)->toBeNull();
});
