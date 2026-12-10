<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Modul;
use Illuminate\Database\Seeder;

/**
 * Modul asli dari database/seeders/data/modules.json (artikel Medium NEV, termasuk isi artikel).
 * updateOrCreate by url_eksternal; divisi & penyusun dicari lewat nama (null jika tidak ketemu).
 * Field null tetap null; _catatan & penulis_sumber diabaikan.
 */
class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/modules.json');
        if (! is_file($path)) {
            $this->command?->warn('database/seeders/data/modules.json tidak ditemukan, dilewati.');
            return;
        }

        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        foreach ($data['modules'] ?? [] as $m) {
            $attrs = [
                    'nama_modul'   => $m['nama_modul'],
                    'deskripsi'    => $m['deskripsi'] ?? null,
                    'level'        => $m['level'] ?? null,
                    'urutan'       => $m['urutan'] ?? 0,
                    'divisi_id'    => ! empty($m['divisi']) ? Divisi::where('nama_divisi', $m['divisi'])->value('id') : null,
                    'anggota_id'   => ! empty($m['penyusun']) ? Anggota::where('nama', $m['penyusun'])->value('id') : null,
                    'is_published' => true,
            ];
            $modul = Modul::updateOrCreate(['url_eksternal' => $m['url_eksternal']], $attrs);

            // cover dari JSON hanya mengisi yang kosong, agar cover hasil upload admin tidak tertimpa saat seed ulang
            if (! empty($m['cover']) && empty($modul->cover)) {
                $modul->update(['cover' => $m['cover']]);
            }

            // isi artikel hanya diimpor jika modul belum punya konten (tidak menimpa suntingan admin)
            if (! empty($m['konten']) && $modul->konten()->count() === 0) {
                foreach ($m['konten'] as $i => $k) {
                    $modul->konten()->create([
                        'tipe'     => $k['tipe'],
                        'isi_text' => $k['isi_text'] ?? null,
                        'bahasa'   => $k['bahasa'] ?? null,
                        'isi_file' => $k['isi_file'] ?? null,
                        'urutan'   => $i + 1,
                    ]);
                }
            }
        }
    }
}
