<?php

use App\Models\Publication;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/** Seed sementara HANYA untuk tes ini; bukan seeder produksi. */
function paper(array $over = []): Publication
{
    return Publication::create(array_merge([
        'title' => 'Dummy Paper', 'year' => 2026, 'published_at' => '2026-03-01', 'document_type' => 'Conference Paper',
        'abstract' => 'Dummy abstract text.', 'authors' => [['name' => 'Penulis Satu'], ['name' => 'Penulis Dua']],
        'is_published' => true,
    ], $over));
}

it('menampilkan empty state saat belum ada publikasi', function () {
    $this->get('/publications')->assertOk()->assertSee('No publications yet.')->assertDontSee('id="year-', false);
});

it('mengelompokkan Tahun -> Venue -> Paper dengan urutan yang benar', function () {
    $old = Venue::create(['name' => 'Venue Lama', 'event_date' => '2026-01-10']);
    $new = Venue::create(['name' => 'Venue Baru', 'short_name' => 'VB', 'publisher' => 'Penerbit X', 'location' => 'Kota Y', 'event_date' => '2026-09-05', 'url' => 'https://example.test/v']);
    paper(['title' => 'Paper Lama', 'venue_id' => $old->id]);
    paper(['title' => 'Paper A Awal', 'venue_id' => $new->id, 'published_at' => '2026-08-01']);
    paper(['title' => 'Paper B Akhir', 'venue_id' => $new->id, 'published_at' => '2026-09-01', 'doi' => '10.1000/dummy']);
    paper(['title' => 'Paper 2025', 'year' => 2025, 'published_at' => '2025-05-01']);

    $r = $this->get('/publications')->assertOk();
    $html = $r->getContent();

    // tahun terbaru dulu; navigasi lompat hanya tahun yang ada datanya
    expect(strpos($html, 'id="year-2026"'))->toBeLessThan(strpos($html, 'id="year-2025"'));
    $r->assertSee('href="#year-2026"', false)->assertSee('href="#year-2025"', false)->assertDontSee('year-2024');

    // venue event_date terbaru dulu; paper published_at terbaru dulu
    $pos = fn ($s) => strpos($html, $s);
    expect($pos('Venue Baru'))->toBeLessThan($pos('Venue Lama'))
        ->and($pos('Paper B Akhir'))->toBeLessThan($pos('Paper A Awal'))
        ->and($pos('Paper A Awal'))->toBeLessThan($pos('Paper Lama'));

    // meta venue & link url venue
    $r->assertSee('Penerbit X · Kota Y · 5 September 2026')->assertSee('href="https://example.test/v"', false);
    // fallback inisial saat tanpa gambar
    $r->assertSee('>VB<', false);
});

it('toggle abstrak aksesibel, DOI hanya bila ada, filter & modal lama hilang', function () {
    $v = Venue::create(['name' => 'Venue Uji']);
    $with = paper(['title' => 'Dengan DOI', 'venue_id' => $v->id, 'doi' => '10.1000/dummy']);
    paper(['title' => 'Tanpa DOI', 'venue_id' => $v->id, 'abstract' => null]);

    $r = $this->get('/publications')->assertOk();
    $r->assertSee('aria-expanded="false"', false)->assertSee('aria-controls="abs-'.$with->id.'"', false)
      ->assertSee('id="abs-'.$with->id.'"', false)->assertSee('Read abstract')
      ->assertSee('href="https://doi.org/10.1000/dummy"', false)
      ->assertSee('/publications/'.$with->id, false);

    // hanya satu tombol DOI & satu toggle (paper kedua tanpa abstrak/DOI)
    expect(substr_count($r->getContent(), '>DOI</a>'))->toBe(1)
        ->and(substr_count($r->getContent(), 'pub-abs-toggle"'))->toBe(1);

    $r->assertDontSee('cat-filter')->assertDontSee('pubSortSelect')->assertDontSee('year-nav-btn');
});

it('paper tanpa venue_id memakai venue dari JSON lama dan halaman detail tetap jalan', function () {
    $p = paper(['title' => 'Legacy', 'venue' => ['name' => 'Konferensi Lama', 'location' => 'Kota Z']]);

    $this->get('/publications')->assertOk()->assertSee('Konferensi Lama')->assertSee('Kota Z');
    $this->get('/publications/'.$p->id)->assertOk()->assertSee('Konferensi Lama');
});

it('detail: 1 afiliasi unik tanpa superscript/penomoran, ditulis sekali; >1 afiliasi tetap bernomor', function () {
    $one = paper(['title' => 'Paper Satu Afiliasi',
        'authors' => [['name' => 'Penulis A', 'affil' => '1'], ['name' => 'Penulis B', 'affil' => '1']],
        'affiliations' => ['1' => 'Telkom University, Purwokerto, Indonesia']]);
    $two = paper(['title' => 'Paper Dua Afiliasi',
        'authors' => [['name' => 'Penulis C', 'affil' => '1'], ['name' => 'Penulis D', 'affil' => '2']],
        'affiliations' => ['1' => 'Telkom University', '2' => 'BRIN']]);

    $a = $this->get('/publications/'.$one->id)->assertOk()->getContent();
    expect($a)->not->toContain('<sup class="author-affil-sup">')
        ->and($a)->not->toContain('class="affil-idx"')
        ->and(substr_count($a, 'Telkom University, Purwokerto, Indonesia'))->toBe(1);

    $b = $this->get('/publications/'.$two->id)->assertOk()->getContent();
    expect($b)->toContain('<sup class="author-affil-sup">1</sup>')
        ->and($b)->toContain('<sup class="author-affil-sup">2</sup>')
        ->and($b)->toContain('class="affil-idx">2.');
});
