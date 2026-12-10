<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Open Laboratory = acara terbuka (Public Events), bukan workshop.
        DB::table('agenda')->where('judul', 'like', 'Open Laboratory%')->update(['kategori' => 'event']);
    }

    public function down(): void
    {
        DB::table('agenda')->where('judul', 'like', 'Open Laboratory%')->update(['kategori' => 'workshop']);
    }
};
