<?php

use App\Models\Divisi;
use App\Models\Modul;
use Database\Seeders\ModuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('ModuleSeeder idempotent dan tidak menimpa cover hasil upload admin', function () {
    Divisi::create(['nama_divisi' => 'Sysadmin']);
    $this->seed(ModuleSeeder::class);
    $this->seed(ModuleSeeder::class);

    expect(Modul::count())->toBe(3);
    $m = Modul::first();
    $m->update(['cover' => 'modul/upload.webp']);
    $this->seed(ModuleSeeder::class);

    expect($m->fresh()->cover)->toBe('modul/upload.webp');
});

it('kartu modul: placeholder netral tanpa cover, link ke halaman detail di tab yang sama', function () {
    Modul::create(['nama_modul' => 'Modul Uji', 'url_eksternal' => 'https://medium.networkevolution.my.id/modul/x', 'is_published' => true]);

    $res = $this->get('/modules')->assertOk()
        ->assertSee('nev-module-cover--empty', false)
        ->assertSee('Learning Modules')
        ->assertSee('data-reveal', false)
        ->assertSee(url('/modules/'.Modul::first()->id), false);
    expect($res->getContent())->not->toMatch('/class="nev-module-card[^>]*target="_blank"/');
});

it('detail modul tidak redirect ke Medium: heading, TOC, blok kode dengan Copy, tautan asal', function () {
    $m = Modul::create(['nama_modul' => 'Modul Artikel', 'url_eksternal' => 'https://medium.networkevolution.my.id/modul/x', 'is_published' => true]);
    $m->konten()->createMany([
        ['tipe' => 'heading', 'isi_text' => 'Bagian Satu', 'urutan' => 1],
        ['tipe' => 'text', 'isi_text' => 'Klik **Next** lalu lanjut', 'urutan' => 2],
        ['tipe' => 'heading', 'isi_text' => 'Bagian Dua', 'urutan' => 3],
        ['tipe' => 'code', 'isi_text' => "sudo apt update && upgrade -y\nip a", 'bahasa' => 'bash', 'urutan' => 4],
    ]);

    $this->get('/modules/'.$m->id)->assertOk()
        ->assertSee('<h2 id="sec-1">Bagian Satu</h2>', false)
        ->assertSee('href="#sec-2"', false)
        ->assertSee('<strong>Next</strong>', false)
        ->assertSee('data-copy', false)
        ->assertSee('sudo apt update &amp;&amp; upgrade -y', false)
        ->assertSee('Originally published on NEV Medium');
});

it('ModuleSeeder mengimpor isi artikel (heading/code) dan cover dari JSON', function () {
    $this->seed(ModuleSeeder::class);
    $m = Modul::where('url_eksternal', 'like', '%NGINX%')->first();

    expect($m->cover)->toStartWith('/images/modules/')
        ->and($m->konten()->where('tipe', 'heading')->count())->toBeGreaterThan(0)
        ->and($m->konten()->where('tipe', 'code')->count())->toBe(5);
    foreach ($m->konten()->where('tipe', 'image')->get() as $k) {
        expect(file_exists(public_path(ltrim($k->isi_file, '/'))))->toBeTrue();
    }
    expect(file_exists(public_path(ltrim($m->cover, '/'))))->toBeTrue();
});

it('utilitas reveal dan zoom ada di layout dengan fallback reduced-motion', function () {
    $this->get('/modules')->assertOk()
        ->assertSee('.js [data-reveal]:not(.in)', false)
        ->assertSee('.nev-zoom', false)
        ->assertSee('prefers-reduced-motion', false);
});

it('tombol utama /modules scroll ke daftar modul di halaman yang sama (tanpa link ke Medium)', function () {
    $html = $this->get('/modules')->assertOk()
        ->assertSee('href="#learning-modules"', false)
        ->assertSee('Explore Learning Modules')
        ->assertSee('id="learning-modules"', false)
        ->assertDontSee('Visit our repository')
        ->getContent();

    expect($html)->not->toMatch('/class="nev-btn nev-btn-primary"[^>]*medium\.networkevolution/');
});
