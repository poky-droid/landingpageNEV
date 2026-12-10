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

it('kartu modul memakai placeholder netral tanpa cover dan membuka link eksternal di tab baru', function () {
    Modul::create(['nama_modul' => 'Modul Uji', 'url_eksternal' => 'https://medium.networkevolution.my.id/modul/x', 'is_published' => true]);

    $this->get('/modules')->assertOk()
        ->assertSee('nev-module-cover--empty', false)
        ->assertSee('target="_blank"', false)
        ->assertSee('data-reveal', false);
});

it('utilitas reveal dan zoom ada di layout dengan fallback reduced-motion', function () {
    $this->get('/modules')->assertOk()
        ->assertSee('.js [data-reveal]:not(.in)', false)
        ->assertSee('.nev-zoom', false)
        ->assertSee('prefers-reduced-motion', false);
});
