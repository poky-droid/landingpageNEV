<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Data migration: terjemahkan deskripsi jabatan (Head & Deputy) dan departemen ke bahasa Inggris.
 * Hanya baris yang deskripsinya MASIH sama persis dengan teks lama yang diubah, sehingga
 * deskripsi yang sudah diedit lewat admin panel tidak tertimpa.
 */
return new class extends Migration
{
    private const JABATAN = [
        'Bertanggung jawab penuh atas arah strategis laboratorium, pengambil kebijakan tertinggi organisasi, serta representasi eksternal institusi Network Evolution.' =>
            'Holds overall responsibility for the laboratory\'s strategic direction, serves as the organization\'s highest decision-maker, and represents Network Evolution externally.',
        'Mengkoordinasikan operasional divisi riset, pengawasan program kerja, pembinaan internal fungsionaris, serta akselerasi program kerja laboratorium.' =>
            'Coordinates the operations of the research divisions, oversees work programs, mentors internal staff, and accelerates the laboratory\'s work programs.',
    ];

    private const DEPARTEMEN = [
        'Bertanggung jawab atas riset ilmiah kurikulum praktikum, penyusunan dan pembaharuan modul pembelajaran, program sertifikasi teknis, serta publikasi paper dan prosiding konferensi internasional.' =>
            'Responsible for scientific research on the practicum curriculum, the development and updating of learning modules, technical certification programs, and the publication of papers and international conference proceedings.',
        'Mengelola pembinaan dan kaderisasi fungsionaris, pelaksanaan rekrutmen anggota baru (Open Recruitment), evaluasi performa internal berkala, serta program team building dan bonding lab.' =>
            'Manages staff development and succession, runs new-member recruitment (Open Recruitment), conducts periodic internal performance evaluations, and organizes team-building and lab bonding programs.',
        'Merancang identitas visual dan branding laboratorium, produksi materi promosi grafis & multimedia, pengelolaan media sosial resmi, serta dokumentasi visual seluruh kegiatan NEV.' =>
            'Designs the laboratory\'s visual identity and branding, produces graphic and multimedia promotional materials, manages the official social media accounts, and documents all NEV activities visually.',
        'Membangun relasi eksternal, kemitraan strategis dengan industri teknologi, kolaborasi riset antar-laboratorium dan institusi kampus, serta komunikasi publik dan keprotokoleran.' =>
            'Builds external relations and strategic partnerships with the technology industry, coordinates research collaboration across laboratories and campus institutions, and handles public communication and protocol.',
    ];

    public function up(): void
    {
        $this->apply(self::JABATAN, 'jabatan', false);
        $this->apply(self::DEPARTEMEN, 'departemen', false);
    }

    public function down(): void
    {
        $this->apply(self::JABATAN, 'jabatan', true);
        $this->apply(self::DEPARTEMEN, 'departemen', true);
    }

    private function apply(array $map, string $table, bool $reverse): void
    {
        foreach ($map as $old => $new) {
            [$from, $to] = $reverse ? [$new, $old] : [$old, $new];
            DB::table($table)->where('deskripsi', $from)->update(['deskripsi' => $to]);
        }
    }
};
