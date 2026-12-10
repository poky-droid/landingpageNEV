<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('anggota')->where('nama', 'Mellyta Dwi Purwanti')->update(['nama' => 'Mellyta Dwi Purwati']);
        Cache::forget('home-stats');
    }

    public function down(): void
    {
        DB::table('anggota')->where('nama', 'Mellyta Dwi Purwati')->update(['nama' => 'Mellyta Dwi Purwanti']);
        Cache::forget('home-stats');
    }
};
