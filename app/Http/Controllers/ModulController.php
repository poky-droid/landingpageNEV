<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Modul;

class ModulController extends Controller
{
    public function index()
    {
        $moduls = Modul::published()->with(['divisi', 'anggota'])->orderBy('urutan')->latest('created_at')->get();

        return view('pages.modul.index', [
            'moduls'      => $moduls,
            'totalModul'  => $moduls->count(),
            'totalDivisi' => Divisi::count(),
            'divisiList'  => Divisi::whereIn('id', $moduls->pluck('divisi_id')->filter()->unique())->get(),
        ]);
    }

    public function show(int $id)
    {
        $modul = Modul::published()->with(['konten', 'divisi', 'anggota'])->find($id);

        if (! $modul) {
            return redirect('/modules');
        }
        return view('pages.modul.show', compact('modul'));
    }
}
