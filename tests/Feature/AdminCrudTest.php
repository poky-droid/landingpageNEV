<?php

use App\Filament\Resources\Agenda\AgendaResource;
use App\Filament\Resources\Anggota\AnggotaResource;
use App\Filament\Resources\Departemen\DepartemenResource;
use App\Filament\Resources\Divisi\DivisiResource;
use App\Filament\Resources\Jabatan\JabatanResource;
use App\Filament\Resources\Modul\ModulResource;
use App\Filament\Resources\News\NewsResource;
use App\Filament\Resources\Publications\PublicationResource;
use App\Filament\Resources\Sponsors\SponsorResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\Venues\VenueResource;
use App\Models\{Agenda, Anggota, Departemen, Divisi, Jabatan, Modul, News, Publication, Sponsor, User, Venue};
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function page(string $resource, string $key): string
{
    return $resource::getPages()[$key]->getPage();
}

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel('admin');
});

it('membuat divisi, jabatan, departemen, sponsor', function () {
    Livewire::test(page(DivisiResource::class, 'create'))->fillForm(['nama_divisi' => 'Uji Divisi'])->call('create')->assertHasNoFormErrors();
    Livewire::test(page(JabatanResource::class, 'create'))->fillForm(['nama_jabatan' => 'Uji Jabatan', 'urutan' => 5])->call('create')->assertHasNoFormErrors();
    Livewire::test(page(DepartemenResource::class, 'create'))->fillForm(['nama' => 'Uji Dept'])->call('create')->assertHasNoFormErrors();
    Livewire::test(page(SponsorResource::class, 'create'))->fillForm(['nama' => 'Uji Sponsor', 'gambar' => UploadedFile::fake()->image('logo.png')])->call('create')->assertHasNoFormErrors();
    expect(Divisi::count() + Jabatan::count() + Departemen::count() + Sponsor::count())->toBe(4);
});

it('membuat anggota dengan foto + relasi', function () {
    $j = Jabatan::create(['nama_jabatan' => 'Head of Laboratory', 'urutan' => 1]);
    $d = Divisi::create(['nama_divisi' => 'Net']);
    Livewire::test(page(AnggotaResource::class, 'create'))
        ->fillForm(['nama' => 'Uji Anggota', 'nim' => '123', 'jabatan_id' => $j->id, 'divisi_id' => $d->id, 'foto' => UploadedFile::fake()->image('a.jpg')])
        ->call('create')->assertHasNoFormErrors();
    $a = Anggota::firstOrFail();
    expect($a->foto)->not->toBeNull();
    Storage::disk('public')->assertExists($a->foto);
});

it('membuat user admin dan password ter-hash', function () {
    Livewire::test(page(UserResource::class, 'create'))->fillForm(['name' => 'B', 'email' => 'b@x.test', 'password' => 'rahasia-123'])->call('create')->assertHasNoFormErrors();
    $u = User::where('email', 'b@x.test')->firstOrFail();
    expect(Hash::check('rahasia-123', $u->password))->toBeTrue();
});

it('membuat agenda', function () {
    Livewire::test(page(AgendaResource::class, 'create'))->fillForm(['judul' => 'Uji', 'tanggal' => '2026-12-20', 'kategori' => 'event'])->call('create')->assertHasNoFormErrors();
    expect(Agenda::count())->toBe(1);
});

it('membuat berita dengan repeater konten + foto, lalu tampil di publik', function () {
    Livewire::test(page(NewsResource::class, 'create'))
        ->fillForm([
            'judul' => 'Berita Uji', 'kategori' => 'BOOTCAMP', 'lead_text' => 'Ringkas', 'is_published' => true,
            'gambar' => UploadedFile::fake()->image('c.jpg'),
            'konten' => [
                ['tipe' => 'text', 'isi_text' => 'Paragraf satu'],
                ['tipe' => 'image', 'isi_file' => [UploadedFile::fake()->image('d.jpg')]],
            ],
        ])->call('create')->assertHasNoFormErrors();
    $n = News::with('konten')->firstOrFail();
    expect($n->konten)->toHaveCount(2);
    $this->get('/news/'.$n->id)->assertOk()->assertSee('Paragraf satu');
    $this->get('/news')->assertOk()->assertSee('Berita Uji');
});

it('edit-simpan berita hasil seeder tidak merusak konten', function () {
    $this->seed(\Database\Seeders\NewsSeeder::class);
    $n = News::with('konten')->has('konten')->first();
    if (! $n) { $this->markTestSkipped('seeder tanpa konten'); }
    $before = $n->konten->count();
    Livewire::test(page(NewsResource::class, 'edit'), ['record' => $n->getKey()])->call('save')->assertHasNoFormErrors();
    expect($n->fresh()->konten()->count())->toBe($before);
});

it('membuat modul (link Medium) dan tampil di /modules', function () {
    Livewire::test(page(ModulResource::class, 'create'))->fillForm(['nama_modul' => 'Modul Uji', 'level' => 'Basic', 'url_eksternal' => 'https://medium.com/x', 'is_published' => true])->call('create')->assertHasNoFormErrors();
    expect(Modul::count())->toBe(1);
    $this->get('/modules')->assertOk()->assertSee('Modul Uji');
});

it('membuat venue (dengan gambar) dan publikasi yang memilih venue_id', function () {
    Livewire::test(page(VenueResource::class, 'create'))
        ->fillForm(['name' => 'Konferensi Uji', 'short_name' => 'KU', 'event_date' => '2026-03-12', 'image' => UploadedFile::fake()->image('logo.png')])
        ->call('create')->assertHasNoFormErrors();
    $v = Venue::firstOrFail();
    expect($v->image)->not->toBeNull();
    Storage::disk('public')->assertExists($v->image);

    Livewire::test(page(PublicationResource::class, 'create'))
        ->fillForm([
            'title' => 'Paper Uji', 'year' => 2026, 'category' => 'others', 'venue_id' => $v->id,
            'authors' => [['name' => 'Penulis A', 'affil' => '1']],
            'affiliations' => ['1' => 'Telkom University Purwokerto'],
            'keywords' => ['jaringan'], 'is_published' => true,
        ])->call('create')->assertHasNoFormErrors();
    $p = Publication::firstOrFail();
    expect($p->venue_id)->toBe($v->id)->and($p['venue']['name'])->toBe('Konferensi Uji')->and($p->authors[0]['name'])->toBe('Penulis A');
    Livewire::test(page(PublicationResource::class, 'edit'), ['record' => $p->getKey()])->assertFormSet(['venue_id' => $v->id]);
    $this->get('/publications')->assertOk()->assertSee('Paper Uji');
});

it('login /admin lewat form dengan kredensial seeder, dan tamu ditolak', function () {
    auth()->logout();
    $this->get('/admin')->assertRedirect('/admin/login');

    $user = User::factory()->create(['password' => 'rahasia-123']);
    Livewire::test(\Filament\Auth\Pages\Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'rahasia-123'])
        ->call('authenticate')->assertHasNoFormErrors();
    $this->assertAuthenticatedAs($user);
});
