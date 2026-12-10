<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const ROOM = 'Lab Riset Network Security';

    /** [kolom lokasi lama => baru] pada tabel agenda */
    private function lokasi(): array
    {
        return [
            'Lab Network Evolution (NEV)'                    => self::ROOM,
            'Lab NETSEC'                                     => self::ROOM,
            'Aula & Lab Network Evolution Telkom Purwokerto' => 'Aula & Lab Riset Network Security Telkom Purwokerto',
            'SMK Mitra Binaan & Lab Jaringan Banyumas'       => 'SMK Mitra Binaan',
            'Hybrid / Lab Network Evolution'                 => 'Hybrid / Lab Riset Network Security',
        ];
    }

    public function up(): void
    {
        foreach ($this->lokasi() as $old => $new) {
            DB::table('agenda')->where('lokasi', $old)->update(['lokasi' => $new]);
        }
        foreach (DB::table('news_konten')->where('isi_text', 'like', '%di ruang Lab NETSEC.%')->get(['id', 'isi_text']) as $r) {
            DB::table('news_konten')->where('id', $r->id)
                ->update(['isi_text' => str_replace('di ruang Lab NETSEC.', 'di ruang ' . self::ROOM . '.', $r->isi_text)]);
        }
    }

    public function down(): void
    {
        foreach ($this->lokasi() as $old => $new) {
            // Lab NETSEC & Lab Network Evolution (NEV) sama-sama jadi ROOM; down hanya memulihkan yang unik
            if ($new !== self::ROOM) {
                DB::table('agenda')->where('lokasi', $new)->update(['lokasi' => $old]);
            }
        }
    }
};
