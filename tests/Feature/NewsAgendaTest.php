<?php

use App\Models\Agenda;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('setiap agenda di daftar punya data-date YYYY-MM-DD yang menjadi sumber penanda kalender', function () {
    $dates = ['2025-12-12', '2026-01-31', '2026-02-28', '2026-10-24', '2026-12-01'];
    foreach ($dates as $i => $d) {
        Agenda::create(['judul' => "Agenda $i", 'kategori' => 'event', 'tanggal' => $d, 'is_published' => true]);
    }

    $html = $this->get('/news')->assertOk()->getContent();

    foreach ($dates as $d) {
        expect($html)->toContain('data-date="'.$d.'"');
    }
    // penanda tidak lagi hardcoded di JS
    expect($html)->not->toContain("'2026-10-29': 'dot-event'");
    expect($html)->toContain('agendaCards.forEach(card => { if (card.dataset.date)');
});

it('kategori filter chip cocok dengan data kategori agenda', function () {
    Agenda::create(['judul' => 'Open Laboratory X', 'kategori' => 'event', 'tanggal' => '2026-10-24', 'is_published' => true]);

    $this->get('/news')->assertOk()
        ->assertSee('data-filter="event"', false)
        ->assertSee('data-category="event"', false);
});

it('data seed tidak lagi menyebut Lab NETSEC / Lab Network Evolution / Lab Jaringan Banyumas sebagai ruangan', function () {
    $agenda = file_get_contents(database_path('seeders/data/agenda.json'));
    $news = file_get_contents(database_path('seeders/data/news.json'));

    foreach (['Lab NETSEC', 'Lab Network Evolution', 'Lab Jaringan Banyumas'] as $old) {
        expect($agenda)->not->toContain($old);
        expect($news)->not->toContain($old);
    }
    expect($agenda)->toContain('Lab Riset Network Security');
    expect($news)->toContain('di ruang Lab Riset Network Security.');
});
