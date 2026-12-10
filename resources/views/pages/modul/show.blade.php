@extends('pages.layout.master')

@section('title', $modul->nama_modul)
@section('meta_description', \Illuminate\Support\Str::limit($modul->deskripsi, 155))

@section('content')
<div class="cyber-grid-overlay"></div>

<main class="nev-modul-detail">
  <nav class="nev-back"><a href="{{ url('/modules') }}" class="nev-link">All modules</a></nav>

  <article class="nev-modul-article">
    <header>
      <div class="nev-module-meta">
        @if($modul->divisi)<span class="nev-tag">{{ $modul->divisi->nama_divisi }}</span>@endif
        @if($modul->level)<span class="nev-tag">{{ $modul->level }}</span>@endif
      </div>
      <h1>{{ $modul->nama_modul }}</h1>
      @if($modul->anggota)<p class="nev-byline">Written by {{ $modul->anggota->nama }}</p>@endif
      @if($modul->deskripsi)<p class="nev-lead">{{ $modul->deskripsi }}</p>@endif
    </header>

    @if($modul->cover_url)
      <img class="nev-modul-cover" src="{{ $modul->cover_url }}" alt="" fetchpriority="high" decoding="async">
    @endif

    <div class="nev-prose">
      @foreach($modul->konten as $k)
        @if($k->tipe === 'text')
          <p>{!! nl2br(e($k->isi_text)) !!}</p>
        @elseif($k->tipe === 'image' && $k->file_url)
          <figure><img src="{{ $k->file_url }}" alt="" loading="lazy" decoding="async"></figure>
        @elseif($k->tipe === 'file' && $k->file_url)
          <p><a class="nev-file" href="{{ $k->file_url }}" target="_blank" rel="noopener"><svg class="nev-ic" style="vertical-align:-2px;margin-right:4px" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M12 12v6"/><path d="m9 15 3 3 3-3"/></svg>Download attachment {{ $loop->iteration }}</a></p>
        @endif
      @endforeach
    </div>
  </article>
</main>

<section id="footer" class="footer-section">
  @include('pages.footer.conten')
</section>
@endsection

@push('styles')
<style>
.nev-modul-detail { position: relative; z-index: 1; max-width: 780px; margin: 0 auto; padding: 120px 20px 80px; }
.nev-back a { color: var(--nev-muted); text-decoration: none; font-size: .9rem; font-weight: 600; }
.nev-back a:hover { color: var(--nev-accent-text); }
.nev-modul-article { margin-top: 16px; background: var(--nev-surface); border: 1px solid var(--nev-line); border-radius: var(--nev-radius); padding: clamp(20px, 4vw, 40px); box-shadow: var(--nev-shadow); }
.nev-modul-article h1 { font-size: clamp(1.6rem, 4vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; margin: 12px 0 8px; color: var(--nev-ink); }
.nev-byline { color: var(--nev-muted); font-size: .9rem; margin: 0 0 12px; }
.nev-lead { font-size: 1.05rem; line-height: 1.65; color: var(--nev-ink-2); }
.nev-modul-cover { width: 100%; border-radius: 8px; border: 1px solid var(--nev-line); margin: 16px 0; }
.nev-prose p { line-height: 1.75; color: var(--nev-ink-2); }
.nev-prose figure img { width: 100%; border-radius: 8px; border: 1px solid var(--nev-line); }
.nev-file { font-weight: 700; color: var(--nev-accent-text); }
.nev-module-meta { display: flex; gap: 6px; flex-wrap: wrap; }
.footer-section { position: relative; z-index: 2; padding: 0 !important; }
</style>
@endpush
