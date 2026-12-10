<?php

use App\Models\Anggota;
use App\Models\Divisi;
use Database\Seeders\DivisionMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menugaskan divisi dari divisions.json (case-insensitive), mereset lama, tanpa membuat anggota baru', function () {
    $sys = Divisi::create(['nama_divisi' => 'Sysadmin']);
    Divisi::create(['nama_divisi' => 'Networking']);
    Divisi::create(['nama_divisi' => 'Cyber Security']);

    $a = Anggota::create(['nama' => 'm. abdad mubarok', 'divisi_id' => null]);
    $lama = Anggota::create(['nama' => 'Orang Lama', 'divisi_id' => $sys->id, 'jurusan' => 'S1 X']);

    $this->seed(DivisionMemberSeeder::class);

    expect($a->fresh()->divisi_id)->toBe($sys->id)
        ->and($a->fresh()->nama)->toBe('m. abdad mubarok')
        ->and($lama->fresh()->divisi_id)->toBeNull()
        ->and($lama->fresh()->jurusan)->toBe('S1 X')
        ->and(Anggota::count())->toBe(2);
});
