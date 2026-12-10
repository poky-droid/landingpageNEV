<?php

namespace App\Filament\Widgets;

use App\Models\Agenda;
use App\Models\Anggota;
use App\Models\Modul;
use App\Models\News;
use App\Models\Publication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NevStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $next = Agenda::published()->whereDate('tanggal', '>=', today())->orderBy('tanggal')->first();

        return [
            Stat::make('Anggota aktif', Anggota::aktif()->count()),
            Stat::make('Berita terbit', News::published()->count()),
            Stat::make('Modul', Modul::published()->count()),
            Stat::make('Publikasi', Publication::published()->count()),
            Stat::make('Agenda berikutnya', $next ? $next->tanggal->translatedFormat('d M Y') : '—')
                ->description($next?->judul),
        ];
    }
}
