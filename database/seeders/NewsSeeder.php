<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\News;
use App\Support\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Berita & agenda asli NEV, dipindahkan dari array hardcoded di NewsController
 * dan HTML di pages/news/conten.blade.php (lihat seeders/data/*.json).
 * Foto sumber ada di public/images/news/. Saat seeding, tiap foto disalin ke disk media
 * (lokal: storage/app/public, produksi: MinIO) dan yang disimpan di DB adalah path relatif
 * (news/xxx.jpg), sama seperti hasil upload admin. Dengan begitu form Filament bisa
 * membaca/menyimpan ulang fotonya tanpa menghapusnya.
 */
class NewsSeeder extends Seeder
{
    /** Salin /images/... dari public/ ke disk media; null kalau file sumber tidak ada. */
    private function importImage(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        $source = public_path(ltrim($path, '/'));
        if (! is_file($source)) {
            $this->command?->warn("Foto tidak ditemukan, dilewati: $path");
            return null;
        }
        $target = 'news/' . basename($path);
        Storage::disk(Media::disk())->put($target, file_get_contents($source), 'public');
        return $target;
    }

    public function run(): void
    {
        $map = [];
        $articles = json_decode(file_get_contents(__DIR__ . '/data/news.json'), true);

        foreach ($articles as $a) {
            $news = News::updateOrCreate(['judul' => $a['judul']], [
                'kategori'     => $a['kategori'],
                'penulis'      => $a['penulis'],
                'deskripsi'    => $a['lead_text'] ?: strtok($a['deskripsi'], "\n"),
                'lead_text'    => $a['lead_text'],
                'quote'        => $a['quote'],
                'tags'         => $a['tags'],
                'gambar'       => $this->importImage($a['gambar']),
                'is_published' => true,
                'published_at' => $a['tanggal'] . ' 09:00:00',
            ]);

            $news->konten()->delete();
            $urutan = 1;
            foreach ($a['paragraphs'] as $p) {
                $news->konten()->create(['tipe' => 'text', 'isi_text' => $p, 'urutan' => $urutan++]);
            }
            foreach (array_slice($a['galeri'], 1) as $img) {   // gambar pertama = cover
                if ($file = $this->importImage($img)) {
                    $news->konten()->create(['tipe' => 'image', 'isi_file' => $file, 'urutan' => $urutan++]);
                }
            }
            $map[$a['legacy_id']] = $news->id;
        }

        foreach (json_decode(file_get_contents(__DIR__ . '/data/agenda.json'), true) as $ag) {
            Agenda::updateOrCreate(['judul' => $ag['judul'], 'tanggal' => $ag['tanggal']], [
                'label'    => $ag['label'],
                'kategori' => $ag['kategori'],
                'waktu'    => $ag['waktu'],
                'lokasi'   => $ag['lokasi'],
                'news_id'  => $map[$ag['news_legacy_id']] ?? null,
            ]);
        }
    }
}
