<?php

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Jabatan;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('kartu anggota divisi: Head of Network Evolution untuk jabatan urutan 1, selain itu Staff, tanpa jurusan', function () {
    $d = Divisi::create(['nama_divisi' => 'Cyber Security']);
    $head = Jabatan::create(['nama_jabatan' => 'Head of Laboratory', 'urutan' => 1]);
    $other = Jabatan::create(['nama_jabatan' => 'Treasurer', 'urutan' => 4]);
    Anggota::create(['nama' => 'Pemimpin Uji', 'divisi_id' => $d->id, 'jabatan_id' => $head->id, 'jurusan' => 'S1 Rahasia']);
    Anggota::create(['nama' => 'Bendahara Uji', 'divisi_id' => $d->id, 'jabatan_id' => $other->id, 'jurusan' => 'S1 Rahasia']);
    Anggota::create(['nama' => 'Tanpa Jabatan', 'divisi_id' => $d->id, 'jurusan' => 'S1 Rahasia']);

    $this->get('/Cyber-Security')->assertOk()
        ->assertSee('Head of Network Evolution')
        ->assertDontSee('S1 Rahasia')
        ->assertDontSee('Treasurer');
});
