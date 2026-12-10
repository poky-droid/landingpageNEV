<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tambahan supaya seluruh konten publik bisa dikelola dari admin panel.
 * Tidak mengubah migration lama, jadi aman untuk database yang sudah berjalan.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Departemen kepengurusan (ARD, HR, Media Creative, PR) — beda dengan divisi keahlian
        Schema::create('departemen', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::table('jabatan', function (Blueprint $table) {
            $table->unsignedInteger('urutan')->default(99);
            $table->boolean('is_bph')->default(false);   // tampil di blok pimpinan halaman Organisasi
            $table->text('deskripsi')->nullable();       // tugas jabatan, tampil di kartu pimpinan
        });

        Schema::table('divisi', function (Blueprint $table) {
            $table->text('deskripsi')->nullable();
        });

        Schema::table('anggota', function (Blueprint $table) {
            $table->string('nim', 50)->nullable()->change();
            $table->string('password')->nullable()->change();
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->nullOnDelete();
            $table->string('angkatan', 10)->nullable();
            $table->text('bio')->nullable();
            $table->string('link_profil')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
        });

        Schema::table('news', function (Blueprint $table) {
            $table->string('kategori', 100)->nullable();
            $table->string('penulis', 150)->nullable();   // mis. "Humas & Kemitraan"
            $table->text('lead_text')->nullable();
            $table->text('quote')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
        });

        // Agenda kegiatan (kalender di halaman News)
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('label', 60)->nullable();          // teks badge, mis. "OPREC NEV"
            $table->enum('kategori', ['workshop', 'pelatihan', 'event'])->default('event');
            $table->date('tanggal');
            $table->string('waktu', 60)->nullable();          // "09.00 – 15.00 WIB"
            $table->string('lokasi')->nullable();
            $table->foreignId('news_id')->nullable()->constrained('news')->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->index('tanggal');
        });

        Schema::table('modul', function (Blueprint $table) {
            $table->foreignId('divisi_id')->nullable()->constrained('divisi')->nullOnDelete();
            $table->string('level', 30)->nullable();      // Basic / Intermediate / Advanced
            $table->string('cover')->nullable();
            $table->string('url_eksternal')->nullable();  // mis. artikel Medium
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('modul', function (Blueprint $table) {
            $table->dropConstrainedForeignId('divisi_id');
            $table->dropColumn(['level', 'cover', 'url_eksternal', 'is_published', 'urutan', 'updated_at']);
        });
        Schema::dropIfExists('agenda');
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'penulis', 'lead_text', 'quote', 'tags', 'is_published', 'published_at']);
        });
        Schema::table('anggota', function (Blueprint $table) {
            $table->dropConstrainedForeignId('departemen_id');
            $table->dropColumn(['angkatan', 'bio', 'link_profil', 'urutan', 'is_active']);
        });
        Schema::table('divisi', fn (Blueprint $table) => $table->dropColumn('deskripsi'));
        Schema::table('jabatan', fn (Blueprint $table) => $table->dropColumn(['urutan', 'is_bph', 'deskripsi']));
        Schema::dropIfExists('departemen');
    }
};
