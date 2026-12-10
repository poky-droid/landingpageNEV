{{-- Daftar modul dari database. Data: $moduls (ModulController@index) --}}
<section class="nev-modules" aria-labelledby="modulesHeading">
  <header class="nev-modules-head">
    <p class="eyebrow">Learning Modules</p>
    <h2 id="modulesHeading" class="nev-modules-title">Practical &amp; Learning Modules</h2>
    @if($divisiList->isNotEmpty())
    <div class="nev-modules-filter" role="tablist" aria-label="Filter by division">
      <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm nev-chip is-active" data-filter="all">All</button>
      @foreach($divisiList as $d)
      <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm nev-chip" data-filter="d{{ $d->id }}">{{ $d->nama_divisi }}</button>
      @endforeach
    </div>
    @endif
  </header>

  @if($moduls->isEmpty())
    <p class="nev-modules-empty">Modules are being prepared. In the meantime, the full materials are available in the NEV Medium repository.</p>
  @else
  <div class="nev-modules-grid">
    @foreach($moduls as $m)
    <a href="{{ $m->link }}" class="nev-module-card nev-card" data-reveal data-divisi="d{{ $m->divisi_id }}"
       @if($m->url_eksternal) target="_blank" rel="noopener" @if(str_contains($m->url_eksternal, 'medium.networkevolution.my.id')) data-transition="medium" @endif @endif>
      <div class="nev-module-media nev-zoom">
        @if($m->cover_url)
        <img class="nev-module-cover" src="{{ $m->cover_url }}" alt="" loading="lazy" decoding="async">
        @else
        <div class="nev-module-cover nev-module-cover--empty" aria-hidden="true"><img src="{{ asset('images/brand/nev-mark-lg.png') }}" alt="" loading="lazy" decoding="async"></div>
        @endif
      </div>
      <div class="nev-module-body">
        <div class="nev-module-meta">
          @if($m->divisi)<span class="nev-tag">{{ $m->divisi->nama_divisi }}</span>@endif
          @if($m->level)<span class="nev-tag">{{ $m->level }}</span>@endif
        </div>
        <h3 class="nev-module-title">{{ $m->nama_modul }}</h3>
        @if($m->deskripsi)<p class="nev-module-desc">{{ \Illuminate\Support\Str::limit($m->deskripsi, 140) }}</p>@endif
        <span class="nev-module-cta"><span class="nev-link">{{ $m->url_eksternal ? 'Read on Medium' : 'Open module' }}</span></span>
      </div>
    </a>
    @endforeach
  </div>
  @endif
</section>

<style>
.nev-modules { width: 100%; max-width: 1180px; margin: 0 auto; position: relative; z-index: 1; }
.nev-modules-head { display: flex; flex-direction: column; align-items: center; gap: 10px; margin-bottom: 28px; text-align: center; }
.nev-modules-title { font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 800; letter-spacing: -0.02em; color: var(--nev-ink); margin: 0; position: relative; padding-bottom: 14px; }
.nev-modules-filter { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 8px; }
.nev-module-card { display: flex; flex-direction: column; padding: 0; overflow: hidden; text-decoration: none; color: inherit; }
.nev-modules-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
.nev-module-media { border-bottom: 1px solid var(--nev-line); }
.nev-module-cover { width: 100%; aspect-ratio: 16 / 9; object-fit: cover; display: block; }
.nev-module-cover--empty { display: flex; align-items: center; justify-content: center; background: var(--nev-surface-2); }
.nev-module-cover--empty img { width: 56px; height: 56px; object-fit: contain; opacity: .35; }
[data-theme="dark"] .nev-module-cover--empty img { filter: brightness(0) invert(1); opacity: .22; }
.nev-module-media:has(.nev-module-cover--empty) img { transform: none !important; }
.nev-module-body { padding: 18px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
.nev-module-meta { display: flex; gap: 6px; flex-wrap: wrap; }
.nev-module-title { font-size: 1.05rem; font-weight: 700; line-height: 1.35; margin: 0; color: var(--nev-ink); }
.nev-module-desc { font-size: .9rem; line-height: 1.55; color: var(--nev-muted); margin: 0; }
.nev-module-cta { margin-top: auto; padding-top: 6px; font-size: .85rem; font-weight: 600; }
.nev-modules-empty { text-align: center; color: var(--nev-muted); background: var(--nev-surface); border: 1px dashed var(--nev-line-strong); border-radius: 8px; padding: 32px 20px; margin: 0; }
.nev-module-card:is(:hover, :focus-visible) .nev-link { background-size: 100% 2px; }
.nev-module-card.is-hidden { display: none; }
</style>

<script>
document.querySelectorAll('.nev-chip').forEach(btn => btn.addEventListener('click', () => {
  document.querySelectorAll('.nev-chip').forEach(b => b.classList.toggle('is-active', b === btn));
  const f = btn.dataset.filter;
  document.querySelectorAll('.nev-module-card').forEach(c => c.classList.toggle('is-hidden', f !== 'all' && c.dataset.divisi !== f));
}));
</script>
