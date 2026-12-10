<?php

namespace App\Http\Controllers;

use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function sysadmin()
    {
        return $this->divisi('Sysadmin', 'pages.divisions.ReadmoreSysadmin');
    }

    public function cybersecurity()
    {
        return $this->divisi('Cyber Security', 'pages.divisions.ReadmoreSyber');
    }

    public function networking()
    {
        return $this->divisi('Networking', 'pages.divisions.ReadmoreNetworking');
    }

    private function divisi(string $nama, string $view)
    {
        $anggota = Anggota::aktif()->with('jabatan')
            ->whereHas('divisi', fn ($q) => $q->where('nama_divisi', $nama))
            ->orderBy('urutan')->orderBy('nama')
            ->get();

        $totalAnggota = $anggota->count();

        return view($view, compact('anggota', 'totalAnggota'));
    }
}
