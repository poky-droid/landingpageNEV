<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()->terbaru()->with('konten')->get();

        $agenda = Agenda::published()->orderByDesc('tanggal')->get();

        return view('news.index', [
            'featured' => $news->first(),
            'others'   => $news->slice(1, 6)->values(),
            'agenda'   => $agenda,
        ]);
    }

    public function show(int $id)
    {
        $news = News::published()->with(['konten', 'anggota'])->find($id);

        if (! $news) {
            return redirect('/news');
        }

        // Teks -> paragraf, gambar -> slider (cover di depan), file -> lampiran
        $news->paragraphs = $news->konten->where('tipe', 'text')->pluck('isi_text')->filter()->values()->all();
        $news->gambar_list = collect([$news->gambar_url])
            ->merge($news->konten->where('tipe', 'image')->map->file_url)
            ->filter()->unique()->values()->all();
        $news->setRelation('konten', $news->konten->where('tipe', 'file')->values());

        $trendingArticles = News::published()->terbaru()->with('konten')
            ->whereKeyNot($news->id)->limit(4)->get();

        return view('pages.news.Readmore', compact('news', 'trendingArticles'));
    }
}
