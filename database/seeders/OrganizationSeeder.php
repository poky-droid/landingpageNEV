<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Departemen;
use App\Models\Jabatan;
use Illuminate\Database\Seeder;

/**
 * Kepengurusan 2026/2027 — dipindahkan dari array hardcoded di
 * resources/views/pages/organization/conten.blade.php. Setelah di-seed,
 * semua perubahan pengurus dilakukan lewat admin panel.
 */
class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $j = Jabatan::pluck('id', 'nama_jabatan');

        $bph = [
            ['Rio Adi Setiono', 'Head of Laboratory'],
            ['Desi Yuniar Nur Rahmah', 'Deputy Head of Laboratory'],
            ['Dwi Okta Suryaningrum', 'General Secretary'],
            ['Vita Amellia Putri', 'Treasurer'],
        ];
        foreach ($bph as $i => [$nama, $jabatan]) {
            Anggota::updateOrCreate(['nama' => $nama], ['jabatan_id' => $j[$jabatan], 'urutan' => $i + 1]);
        }

        $departemen = [
            ['Academic Research and Development', 'Responsible for scientific research on the practicum curriculum, the development and updating of learning modules, technical certification programs, and the publication of papers and international conference proceedings.',
                'Akbar Eka Wijaya', ['Fatih Satrio Asih Sedjati', 'Gilang Hukma Rahmanda', 'Muhammad Abdul Rasyid', 'Biyan Naufal Remarsha', 'Arjuna Eka Rahmadani', 'M. Abdad Mubarok', 'Raditya Rizki Adi Putra']],
            ['Human Resources', 'Manages staff development and succession, runs new-member recruitment (Open Recruitment), conducts periodic internal performance evaluations, and organizes team-building and lab bonding programs.',
                'Masyul Khofif', ['Anissa Fauzia Isyanti', 'Denis Adityan Rohmansyah']],
            ['Media Creative', 'Designs the laboratory\'s visual identity and branding, produces graphic and multimedia promotional materials, manages the official social media accounts, and documents all NEV activities visually.',
                'Danang Arifudin', ['Bagas Wahyu Dwi Utomo', 'Saifudin Zuhri Ramadhan', 'Mellyta Dwi Purwanti', 'Rafael Albert Christoper Lumban Tobing']],
            ['Public Relations', 'Builds external relations and strategic partnerships with the technology industry, coordinates research collaboration across laboratories and campus institutions, and handles public communication and protocol.',
                'Muhammad Frisqi Abiwardhana', ['Muhammad Arif Azmi', 'Naufal Auriga Heryanto']],
        ];

        // Divisi keahlian — dari daftar $cyberMembers di view Cyber Security
        $cyberId = \App\Models\Divisi::where('nama_divisi', 'Cyber Security')->value('id');
        $cyber = [
            'Desi Yuniar Nur Rahmah' => 'S1 Teknik Telekomunikasi',
            'Dwi Okta Suryaningrum' => 'S1 Teknik Informatika',
            'Anissa Fauzia Isyanti' => 'S1 Teknik Informatika',
            'Naufal Auriga Heryanto' => 'S1 Informatika',
            'Masyul Khofif' => 'S1 Teknik Telekomunikasi',
            'Vita Amellia Putri' => 'S1 Teknik Telekomunikasi',
            'Rio Adi Setiono' => 'S1 Teknik Telekomunikasi',
            'Gilang Hukma Rahmanda' => 'S1 Teknik Telekomunikasi',
        ];

        foreach ($departemen as $i => [$nama, $desk, $koor, $staff]) {
            $d = Departemen::updateOrCreate(['nama' => $nama], ['deskripsi' => $desk, 'urutan' => $i + 1]);

            Anggota::updateOrCreate(['nama' => $koor], [
                'jabatan_id' => $j['Head of Department'], 'departemen_id' => $d->id, 'urutan' => 0,
            ]);
            foreach ($staff as $k => $s) {
                Anggota::updateOrCreate(['nama' => $s], [
                    'jabatan_id' => $j['Staff'], 'departemen_id' => $d->id, 'urutan' => $k + 1,
                ]);
            }
        }

        foreach ($cyber as $nama => $jurusan) {
            Anggota::updateOrCreate(['nama' => $nama], ['divisi_id' => $cyberId, 'jurusan' => $jurusan]);
        }
    }
}
