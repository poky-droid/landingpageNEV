<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Departemen;

class OrganizationController extends Controller
{
    public function index()
    {
        $bph = Anggota::aktif()->with('jabatan')
            ->whereHas('jabatan', fn ($q) => $q->where('is_bph', true))
            ->get()
            ->sortBy([fn ($a, $b) => $a->jabatan->urutan <=> $b->jabatan->urutan, ['urutan', 'asc']])
            ->values();

        // Head & Deputy Head of Laboratory -> slider sorotan; BPH lain (General Secretary, Treasurer) -> kartu
        $spotlight = $bph->filter(fn ($a) => $a->jabatan->urutan <= 2)->values();
        $officers  = $bph->filter(fn ($a) => $a->jabatan->urutan > 2)->values();

        $departemen = Departemen::orderBy('urutan')
            ->with(['anggota' => fn ($q) => $q->aktif()->with('jabatan')])
            ->get()
            ->each(fn ($d) => $d->setRelation('anggota', $d->anggota->sortBy([
                fn ($a, $b) => ($a->jabatan->urutan ?? 99) <=> ($b->jabatan->urutan ?? 99),
                ['urutan', 'asc'],
            ])->values()));

        return view('pages.organization.index', [
            'spotlight'  => $spotlight,
            'officers'   => $officers,
            'departemen' => $departemen,
            'periode'    => config('nev.periode'),
        ]);
    }
}
