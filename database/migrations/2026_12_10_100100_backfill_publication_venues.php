<?php

use App\Support\VenueBackfill;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Buat/cari Venue dari kolom JSON `venue` lama dan isi publications.venue_id. Kolom JSON tidak dihapus. */
    public function up(): void
    {
        VenueBackfill::run();
    }

    public function down(): void
    {
        // data tetap; venue_id dibuang bersama tabel venues pada rollback migrasi sebelumnya
    }
};
