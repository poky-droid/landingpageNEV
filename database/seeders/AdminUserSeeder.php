<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Akun admin awal untuk /admin. Kredensial diambil dari .env:
 *   ADMIN_EMAIL=...   ADMIN_PASSWORD=...
 * Jika ADMIN_PASSWORD kosong, password acak dibuat dan ditampilkan SEKALI di terminal.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@networkevolution.my.id');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin $email sudah ada, dilewati.");
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::create([
            'name' => 'Admin NEV',
            'email' => $email,
            'password' => $password,
        ]);

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin dibuat: $email / $password  (simpan, lalu ganti di /admin)");
        }
    }
}
