<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Divisi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Penugasan divisi anggota dari database/seeders/data/divisions.json (sumber tunggal).
 * Semua penugasan divisi lama direset, lalu diisi ulang. Anggota dicari lewat nama
 * (case-insensitive); tidak membuat anggota baru dan tidak mengubah nama/jurusan.
 */
class DivisionMemberSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/divisions.json');
        if (! is_file($path)) {
            $this->command?->warn('divisions.json tidak ditemukan, dilewati.');
            return;
        }

        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)['divisions'] ?? [];
        $missing = [];

        DB::transaction(function () use ($data, &$missing) {
            Anggota::query()->whereNotNull('divisi_id')->update(['divisi_id' => null]);

            foreach ($data as $divisi => $names) {
                $divisiId = Divisi::whereRaw('LOWER(nama_divisi) = ?', [mb_strtolower($divisi)])->value('id');
                if (! $divisiId) {
                    $missing[] = "divisi: $divisi";
                    continue;
                }
                foreach ($names as $name) {
                    $anggota = Anggota::whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($name))])->first();
                    if (! $anggota) {
                        $missing[] = "$divisi: $name";
                        continue;
                    }
                    $anggota->update(['divisi_id' => $divisiId]);
                }
            }
        });

        Cache::forget('home-stats');

        foreach ($missing as $m) {
            $this->command?->warn("Tidak ditemukan -> $m");
        }
        $this->command?->info(empty($missing) ? 'Semua nama ditemukan.' : count($missing).' nama/divisi tidak ditemukan.');
    }
}
