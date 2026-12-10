<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Data migration: ganti nama jabatan & departemen ke bahasa Inggris, supaya DB yang
 * sudah berjalan ikut berubah tanpa migrate:fresh. Aman dijalankan ulang / di DB kosong.
 */
return new class extends Migration
{
    private const JABATAN = [
        'Ketua Umum'         => 'Head of Laboratory',
        'Wakil Ketua Umum'   => 'Deputy Head of Laboratory',
        'Sekretaris Umum'    => 'General Secretary',
        'Bendahara Umum'     => 'Treasurer',
        'Koordinator Divisi' => 'Head of Department',
        'Staff Divisi'       => 'Staff',
        'Anggota'            => 'Member',
    ];

    private const DEPARTEMEN = [
        'Human Resource' => 'Human Resources',
    ];

    public function up(): void
    {
        $this->rename(self::JABATAN, 'jabatan', 'nama_jabatan', 'jabatan_id', 'anggota');
        $this->rename(self::DEPARTEMEN, 'departemen', 'nama', 'departemen_id', 'anggota');
    }

    public function down(): void
    {
        $this->rename(array_flip(self::JABATAN), 'jabatan', 'nama_jabatan', 'jabatan_id', 'anggota');
        $this->rename(array_flip(self::DEPARTEMEN), 'departemen', 'nama', 'departemen_id', 'anggota');
    }

    /**
     * Ubah nama baris lama. Jika baris dengan nama baru sudah ada (mis. seeder terbaru sempat
     * dijalankan lebih dulu), pindahkan anggotanya ke baris baru lalu hapus baris lama.
     */
    private function rename(array $map, string $table, string $col, string $fk, string $child): void
    {
        foreach ($map as $old => $new) {
            $oldRow = DB::table($table)->where($col, $old)->first();
            if (! $oldRow) {
                continue;
            }
            $newRow = DB::table($table)->where($col, $new)->first();

            if ($newRow) {
                DB::table($child)->where($fk, $oldRow->id)->update([$fk => $newRow->id]);
                DB::table($table)->where('id', $oldRow->id)->delete();
            } else {
                DB::table($table)->where('id', $oldRow->id)->update([$col => $new]);
            }
        }
    }
};
