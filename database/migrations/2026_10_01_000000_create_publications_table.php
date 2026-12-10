<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedSmallInteger('year');
            $table->date('published_at')->nullable();
            $table->string('document_type', 100)->default('Makalah Konferensi');
            $table->string('category', 50)->default('others');
            $table->string('topic', 100)->nullable();
            $table->boolean('peer_reviewed')->default(true);
            $table->string('peer_review_status', 100)->nullable();

            // [{name, affil}] dan {"1": "Nama afiliasi"}
            $table->json('authors')->nullable();
            $table->json('affiliations')->nullable();
            // {name, short, issn, location, date, publisher}
            $table->json('venue')->nullable();

            $table->text('abstract')->nullable();
            $table->json('keywords')->nullable();
            $table->string('doi')->nullable();
            $table->string('publisher_url')->nullable();
            $table->text('citation')->nullable();
            $table->string('research_group', 150)->default('Laboratorium NEV');
            $table->string('license', 100)->nullable();
            $table->string('pages', 50)->nullable();
            $table->json('contributions')->nullable();
            $table->json('references')->nullable();

            $table->string('thumbnail')->nullable();
            $table->string('pdf_file')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
