<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Modul;
use App\Models\News;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $news = News::published()->terbaru()->limit(8)->get();

        // Statistik jarang berubah -> cache supaya beranda tidak query COUNT tiap kunjungan
        $stats = Cache::remember('home-stats', config('nev.stats_ttl'), function () {
            $perDivisi = fn ($nama) => Anggota::aktif()
                ->whereHas('divisi', fn ($q) => $q->where('nama_divisi', $nama))->count();

            return [
                'totalAnggota'              => Anggota::aktif()->count(),
                'totalSysadminMembers'      => $perDivisi('Sysadmin'),
                'totalNetworkingMembers'    => $perDivisi('Networking'),
                'totalCybersecurityMembers' => $perDivisi('Cyber Security'),
                'totalModul'                => Modul::published()->count(),
            ];
        });

        return view('pages.home.home', ['news' => $news] + $stats);
    }
}
