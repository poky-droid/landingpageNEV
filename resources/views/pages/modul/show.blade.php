@extends('pages.layout.master')

@section('title', $modul->nama_modul)
@section('meta_description', \Illuminate\Support\Str::limit((string) ($modul->deskripsi ?: $modul->nama_modul), 155))

@section('content')
@php
  $headings = $modul->konten->where('tipe', 'heading')->values();
  $hid = fn ($k) => 'sec-' . ($headings->search(fn ($h) => $h->id === $k->id) + 1);
  $fmt = fn ($t) => preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', e($t));
@endphp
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
      <p class="nev-byline">
        @if($modul->anggota)<span>{{ $modul->anggota->nama }}</span>@endif
        @if($modul->divisi)<span>{{ $modul->divisi->nama_divisi }}</span>@endif
      </p>
      @if($modul->deskripsi)<p class="nev-lead">{{ $modul->deskripsi }}</p>@endif
    </header>

    @if($modul->cover_url)
      <img class="nev-modul-cover" src="{{ $modul->cover_url }}" alt="" fetchpriority="high" decoding="async">
    @endif

    @if($headings->count() >= 2)
    <nav class="nev-toc" aria-label="Table of contents">
      <p class="nev-toc-title">On this page</p>
      <ol>
        @foreach($headings as $h)
        <li><a href="#sec-{{ $loop->iteration }}" class="nev-link">{{ $h->isi_text }}</a></li>
        @endforeach
      </ol>
    </nav>
    @endif

    <div class="nev-prose">
      @forelse($modul->konten as $k)
        @if($k->tipe === 'heading')
          <h2 id="{{ $hid($k) }}">{{ $k->isi_text }}</h2>
        @elseif($k->tipe === 'text')
          <p>{!! nl2br($fmt($k->isi_text)) !!}</p>
        @elseif($k->tipe === 'code')
          <div class="nev-code">
            <div class="nev-code-bar">
              <span class="nev-code-lang">{{ $k->bahasa ?: 'code' }}</span>
              <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm nev-copy" data-copy aria-label="Copy code">Copy</button>
            </div>
            <pre tabindex="0"><code>{{ $k->isi_text }}</code></pre>
          </div>
        @elseif($k->tipe === 'image' && $k->file_url)
          <figure><img src="{{ $k->file_url }}" alt="" loading="lazy" decoding="async"></figure>
        @elseif($k->tipe === 'file' && $k->file_url)
          <p><a class="nev-file" href="{{ $k->file_url }}" target="_blank" rel="noopener"><svg class="nev-ic" style="vertical-align:-2px;margin-right:4px" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M12 12v6"/><path d="m9 15 3 3 3-3"/></svg>Download attachment {{ $loop->iteration }}</a></p>
        @endif
      @empty
        <p class="nev-empty">The full content of this module has not been added yet.</p>
      @endforelse
    </div>

    @if($modul->url_eksternal)
    <p class="nev-origin"><a href="{{ $modul->url_eksternal }}" target="_blank" rel="noopener noreferrer" class="nev-link">Originally published on NEV Medium</a></p>
    @endif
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
.nev-modul-article { margin-top: 16px; background: var(--nev-surface); border: 1px solid var(--nev-line); border-radius: 8px; padding: clamp(20px, 4vw, 44px); }
.nev-modul-article h1 { font-size: clamp(1.6rem, 4vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.25; margin: 12px 0 8px; color: var(--nev-ink); }
.nev-byline { color: var(--nev-muted); font-size: .9rem; margin: 0 0 12px; display: flex; flex-wrap: wrap; gap: 4px 14px; }
.nev-byline span + span::before { content: "·"; margin-right: 14px; }
.nev-lead { font-size: 1.05rem; line-height: 1.65; color: var(--nev-ink-2); }
.nev-modul-cover { width: 100%; aspect-ratio: 16 / 9; object-fit: cover; border-radius: 8px; border: 1px solid var(--nev-line); margin: 16px 0 24px; display: block; }
.nev-toc { background: var(--nev-surface-2); border: 1px solid var(--nev-line); border-radius: 8px; padding: 14px 18px; margin: 0 0 28px; }
.nev-toc-title { margin: 0 0 6px; font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; color: var(--nev-muted); font-weight: 700; }
.nev-toc ol { margin: 0; padding-left: 1.2em; line-height: 1.9; }
.nev-toc a { color: var(--nev-ink); text-decoration: none; }
.nev-prose { font-size: 1.0625rem; }
.nev-prose p { line-height: 1.8; color: var(--nev-ink-2); margin: 0 0 1.1em; }
.nev-prose strong { color: var(--nev-ink); }
.nev-prose h2 { font-size: 1.35rem; font-weight: 800; letter-spacing: -.01em; line-height: 1.3; margin: 2em 0 .7em; color: var(--nev-ink); scroll-margin-top: 96px; }
.nev-prose figure { margin: 1.4em 0; }
.nev-prose figure img { width: 100%; height: auto; border-radius: 8px; border: 1px solid var(--nev-line); display: block; }
.nev-file { font-weight: 700; color: var(--nev-accent-text); }
.nev-empty { color: var(--nev-muted); }
.nev-code { margin: 1.2em 0; border: 1px solid var(--nev-line-strong); border-radius: 8px; overflow: hidden; background: #0A0B0D; }
.nev-code-bar { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 6px 8px 6px 14px; background: #15181c; border-bottom: 1px solid #2a2f36; }
.nev-code-lang { font: 500 11px/1 'IBM Plex Mono', monospace; letter-spacing: .1em; text-transform: uppercase; color: #8c939c; }
.nev-code .nev-copy { display: none; min-height: 32px; background: transparent; color: #e6e8eb; border-color: #3a4048; }
.js .nev-code .nev-copy { display: inline-flex; }
.nev-code pre { margin: 0; padding: 14px 16px; overflow-x: auto; font: 400 .875rem/1.65 'IBM Plex Mono', ui-monospace, monospace; color: #e6e8eb; white-space: pre; tab-size: 4; }
.nev-code pre:focus-visible { outline: 2px solid var(--nev-accent); outline-offset: -2px; }
.nev-origin { margin: 2.2em 0 0; padding-top: 1.2em; border-top: 1px solid var(--nev-line); font-size: .875rem; }
.footer-section { position: relative; z-index: 2; padding: 0 !important; }
@media (max-width: 640px) { .nev-modul-detail { padding: 100px 12px 60px; } .nev-prose { font-size: 1rem; } }
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('[data-copy]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var code = btn.closest('.nev-code').querySelector('code').textContent;
    var done = function () { btn.textContent = 'Copied'; setTimeout(function () { btn.textContent = 'Copy'; }, 1600); };
    var legacy = function () {
      var t = document.createElement('textarea'); t.value = code; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select(); try { document.execCommand('copy'); done(); } catch (e) {} document.body.removeChild(t);
    };
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(code).then(done, legacy); return; }
    legacy();
  });
});
</script>
@endpush
