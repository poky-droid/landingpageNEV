<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Venue;
use Illuminate\Database\Seeder;

/**
 * Data asli dari database/seeders/data/publications.json (bukan dummy).
 * Field null dibiarkan null; pdf_file tidak diisi. Idempotent (updateOrCreate).
 */
class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/publications.json');
        if (! is_file($path)) {
            $this->command?->warn('database/seeders/data/publications.json tidak ditemukan, dilewati.');
            return;
        }

        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $venues = [];
        foreach ($data['venues'] ?? [] as $v) {
            $venues[$v['key']] = Venue::updateOrCreate(
                ['short_name' => $v['short_name']],
                [
                    'name'       => $v['name'],
                    'publisher'  => $v['publisher'] ?? null,
                    'location'   => $v['location'] ?? null,
                    'event_date' => $v['event_date'] ?? null,
                    'issn'       => $v['issn'] ?? null,
                    'url'        => $v['url'] ?? null,
                ]
            );
        }

        foreach ($data['publications'] ?? [] as $p) {
            Publication::updateOrCreate(
                ['title' => $p['title']],
                [
                    'venue_id'      => isset($p['venue']) ? ($venues[$p['venue']]->id ?? null) : null,
                    'year'          => $p['year'],
                    'published_at'  => $p['published_at'] ?? null,
                    'document_type' => $p['document_type'] ?? 'Conference Paper',
                    'peer_review_status' => $p['peer_review_status'] ?? null,
                    'category'      => $p['category'] ?? 'others',
                    'topic'         => $p['topic'] ?? null,
                    'peer_reviewed' => $p['peer_reviewed'] ?? true,
                    'authors'       => $p['authors'] ?? null,
                    'affiliations'  => $p['affiliations'] ?? null,
                    'abstract'      => $p['abstract'] ?? null,
                    'keywords'      => $p['keywords'] ?? null,
                    'doi'           => $p['doi'] ?? null,
                    'pages'         => $p['pages'] ?? null,
                    'thumbnail'     => $p['thumbnail'] ?? null,
                    'poster_image'  => $p['poster_image'] ?? null,
                    'poster_file'   => $p['poster_file'] ?? null,
                    'is_published'  => true,
                ]
            );
        }
    }
}
