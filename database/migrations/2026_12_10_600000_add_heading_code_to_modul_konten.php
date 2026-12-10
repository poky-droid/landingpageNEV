<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // enum('text','image','file') -> string agar tipe 'heading' & 'code' bisa dipakai (SQLite & MariaDB)
        Schema::table('modul_konten', function (Blueprint $table) {
            $table->string('tipe', 20)->default('text')->change();
        });
        Schema::table('modul_konten', function (Blueprint $table) {
            $table->string('bahasa', 30)->nullable()->after('isi_text');
        });
    }

    public function down(): void
    {
        Schema::table('modul_konten', function (Blueprint $table) {
            $table->dropColumn('bahasa');
        });
    }
};
