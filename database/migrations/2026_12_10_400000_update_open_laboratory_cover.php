<?php

use App\Support\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/news/open-laboratory-netsec.webp');
        if (! is_file($source)) {
            return;
        }
        $target = 'news/open-laboratory-netsec.webp';
        Storage::disk(Media::disk())->put($target, file_get_contents($source), 'public');

        DB::table('news')
            ->where('judul', 'Open Laboratory: Meet The Lab & Eksplorasi Riset NETSEC')
            ->update(['gambar' => $target]);
    }

    public function down(): void
    {
        // foto lama tidak disimpan; tidak ada yang dibalik
    }
};
