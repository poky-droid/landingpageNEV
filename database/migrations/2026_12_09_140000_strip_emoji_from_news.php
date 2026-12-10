<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Membuang emoji dari data berita yang sudah ada di DB (kalimat tidak diubah;
 * hanya emoji dan spasi ganda/spasi di ujung baris). Aman dijalankan ulang.
 */
return new class extends Migration
{
    private function clean(?string $s): ?string
    {
        if ($s === null || $s === '') {
            return $s;
        }
        $s = preg_replace('/[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{FE0F}\x{200D}]/u', '', $s);
        $s = preg_replace('/[ \t]{2,}/', ' ', $s);
        $s = preg_replace('/[ \t]+(\r?\n)/', '$1', $s);

        return trim($s, " \t");
    }

    public function up(): void
    {
        foreach (['judul', 'deskripsi', 'lead_text', 'quote', 'tags', 'penulis', 'kategori'] as $col) {
            DB::table('news')->whereNotNull($col)->orderBy('id')->each(function ($row) use ($col) {
                $new = $this->clean((string) $row->$col);
                if ($new !== $row->$col) {
                    DB::table('news')->where('id', $row->id)->update([$col => $new]);
                }
            });
        }
        DB::table('news_konten')->whereNotNull('isi_text')->orderBy('id')->each(function ($row) {
            $new = $this->clean($row->isi_text);
            if ($new !== $row->isi_text) {
                DB::table('news_konten')->where('id', $row->id)->update(['isi_text' => $new]);
            }
        });
    }

    public function down(): void
    {
        // Emoji yang dibuang tidak dipulihkan.
    }
};
