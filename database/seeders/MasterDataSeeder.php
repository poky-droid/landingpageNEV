<?php

namespace Database\Seeders;

use App\Models\Divisi;
use App\Models\Jabatan;
use Illuminate\Database\Seeder;

/**
 * Data master. Nama divisi HARUS sama persis dengan yang dipakai controller
 * ('Sysadmin', 'Cyber Security', 'Networking').
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $divisi = [
            'Sysadmin'       => 'Administrasi server Linux, virtualisasi, otomasi, dan layanan infrastruktur.',
            'Cyber Security' => 'Keamanan jaringan & sistem, SOC, analisis ancaman, dan hardening.',
            'Networking'     => 'Routing, switching, desain jaringan, dan troubleshooting perangkat.',
        ];
        foreach ($divisi as $nama => $desk) {
            Divisi::updateOrCreate(['nama_divisi' => $nama], ['deskripsi' => $desk]);
        }

        $jabatan = [
            ['Head of Laboratory', 1, true, 'Holds overall responsibility for the laboratory\'s strategic direction, serves as the organization\'s highest decision-maker, and represents Network Evolution externally.'],
            ['Deputy Head of Laboratory', 2, true, 'Coordinates the operations of the research divisions, oversees work programs, mentors internal staff, and accelerates the laboratory\'s work programs.'],
            ['General Secretary', 3, true, null],
            ['Treasurer', 4, true, null],
            ['Head of Department', Jabatan::URUTAN_KOORDINATOR, false, null],   // ditampilkan sebagai "Head of {departemen}"
            ['Staff', 20, false, null],
            ['Member', 30, false, null],
        ];
        foreach ($jabatan as [$nama, $urutan, $bph, $desk]) {
            Jabatan::updateOrCreate(['nama_jabatan' => $nama], ['urutan' => $urutan, 'is_bph' => $bph, 'deskripsi' => $desk]);
        }
    }
}
