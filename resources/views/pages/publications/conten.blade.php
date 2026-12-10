{{-- /publications: Tahun -> Venue -> Paper. Data dari PublicationController@index ($years). --}}
<div class="pub-main-wrapper">

    <header class="pub-head">
        <h1 class="pub-page-title">Publications</h1>

        @if($years->isNotEmpty())
        <nav class="pub-year-jump" aria-label="Jump to year">
            @foreach($years as $y)
                <a href="#year-{{ $y['year'] }}" class="nev-btn nev-btn-secondary nev-btn-sm">{{ $y['year'] }}</a>
            @endforeach
        </nav>
        @endif
    </header>

    @forelse($years as $y)
    <section class="pub-year" id="year-{{ $y['year'] }}" aria-labelledby="year-title-{{ $y['year'] }}">
        <div class="pub-year-head">
            <h2 class="pub-year-title" id="year-title-{{ $y['year'] }}">{{ $y['year'] }}</h2>
            <span class="pub-year-count nev-num">{{ $y['count'] }} {{ \Illuminate\Support\Str::plural('paper', $y['count']) }}</span>
        </div>

        @foreach($y['venues'] as $g)
        @php
            $venue = $g['venue'];
            $meta = collect([$venue->publisher, $venue->location, $venue->event_date?->translatedFormat('j F Y')])->filter()->implode(' · ');
        @endphp
        <article class="pub-venue">
            <div class="pub-venue-head">
                <div class="pub-venue-img">
                    @if($venue->image_url)
                        <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" loading="lazy" decoding="async">
                    @else
                        <span class="pub-venue-initials" aria-hidden="true">{{ $venue->initials }}</span>
                    @endif
                </div>
                <div class="pub-venue-info">
                    <h3 class="pub-venue-name">
                        @if($venue->url)
                            <a href="{{ $venue->url }}" target="_blank" rel="noopener noreferrer" class="nev-link">{{ $venue->name }}</a>
                        @else
                            {{ $venue->name }}
                        @endif
                    </h3>
                    @if($meta)<p class="pub-venue-meta">{{ $meta }}</p>@endif
                </div>
            </div>

            <ul class="pub-papers">
                @foreach($g['papers'] as $paper)
                <li class="pub-paper nev-card{{ $paper->thumbnail ? ' has-poster' : '' }}">
                    @if($paper->thumbnail)
                    <a class="pub-poster" href="{{ $paper->poster_image_url ?: $paper->thumbnail_url }}" target="_blank" rel="noopener noreferrer" aria-label="Open poster: {{ $paper->title }}">
                        <img src="{{ $paper->thumbnail_url }}" alt="Poster: {{ $paper->title }}" loading="lazy" decoding="async">
                    </a>
                    @endif
                    <div class="pub-paper-body">
                    <h4 class="pub-paper-title">
                        <a href="{{ url('/publications/'.$paper->id) }}" class="nev-link">{{ $paper->title }}</a>
                    </h4>
                    @if($paper->authors_short)<p class="pub-paper-authors">{{ $paper->authors_short }}</p>@endif

                    @if($paper->abstract)
                    <p class="pub-abstract" id="abs-{{ $paper->id }}">{{ $paper->abstract }}</p>
                    @endif

                    <div class="pub-actions">
                        @if($paper->abstract)
                        <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm pub-abs-toggle"
                                aria-expanded="false" aria-controls="abs-{{ $paper->id }}"
                                data-label-open="Hide abstract" data-label-closed="Read abstract">Read abstract</button>
                        @endif
                        @if($paper->doi)
                            <a href="{{ $paper->doi_url }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">DOI</a>
                        @else
                            <span class="nev-tag">Forthcoming</span>
                        @endif
                        @if($paper->poster_file_url)
                            <a href="{{ $paper->poster_file_url }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">Poster (PDF)</a>
                        @endif
                        @if($paper->pdf_url)
                            <a href="{{ $paper->pdf_url }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">PDF</a>
                        @endif
                    </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </article>
        @endforeach
    </section>
    @empty
    <p class="pub-empty">No publications yet.</p>
    @endforelse
</div>

<style>
.pub-main-wrapper { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
.pub-head { display: flex; flex-direction: column; align-items: center; gap: 20px; margin-bottom: 56px; text-align: center; }
.pub-page-title { margin: 0; font-size: clamp(2.2rem, 6vw, 3.6rem); line-height: 1.05; color: var(--nev-ink); }
.pub-year-jump { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; }

.pub-year { margin-bottom: 64px; scroll-margin-top: 100px; }
.pub-year-head { display: flex; align-items: baseline; gap: 16px; padding-bottom: 12px; border-bottom: 2px solid var(--nev-ink); margin-bottom: 32px; }
.pub-year-title { margin: 0; font-size: clamp(2.6rem, 8vw, 4.5rem); line-height: 1; color: var(--nev-ink); }
.pub-year-count { margin-left: auto; }

.pub-venue { margin-bottom: 40px; }
.pub-venue-head { display: grid; grid-template-columns: 132px 1fr; gap: 20px; align-items: center; margin-bottom: 16px; }
.pub-venue-img { aspect-ratio: 4 / 3; background: var(--nev-surface-2); border: 1px solid var(--nev-line); border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.pub-venue-img img { width: 100%; height: 100%; object-fit: contain; padding: 8px; display: block; }
.pub-venue-initials { font-family: var(--nev-display); font-size: 1.5rem; color: var(--nev-accent-text); letter-spacing: .02em; text-align: center; padding: 4px; }
.pub-venue-name { margin: 0 0 6px; font-size: 1.15rem; font-weight: 700; line-height: 1.35; color: var(--nev-ink); }
.pub-venue-meta { margin: 0; font-size: .875rem; color: var(--nev-muted); line-height: 1.5; }

.pub-papers { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px; }
.pub-paper { padding: 20px 22px; }
.pub-paper.has-poster { display: grid; grid-template-columns: 120px minmax(0, 1fr); gap: 20px; align-items: start; }
.pub-paper-body { min-width: 0; }
.pub-poster { display: block; aspect-ratio: 1 / 1.414; border: 1px solid var(--nev-line); border-radius: 6px; overflow: hidden; background: var(--nev-surface-2); }
.pub-poster img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .3s ease; }
.pub-poster:hover img { transform: scale(1.03); }
@media (prefers-reduced-motion: reduce) { .pub-poster img { transition: none; } }
.pub-paper-title { margin: 0 0 6px; font-size: 1.05rem; font-weight: 700; line-height: 1.4; }
.pub-paper-authors { margin: 0 0 12px; font-size: .875rem; color: var(--nev-muted); }
.pub-abstract { margin: 0 0 12px; font-size: .9rem; line-height: 1.65; color: var(--nev-ink-2);
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.pub-abstract.is-open { display: block; -webkit-line-clamp: unset; overflow: visible; }
.pub-actions { display: flex; flex-wrap: wrap; gap: 8px; }
.pub-empty { text-align: center; color: var(--nev-muted); padding: 64px 0; margin: 0; }

@media (max-width: 640px) {
    .pub-main-wrapper { padding: 0 16px; }
    .pub-head { margin-bottom: 36px; }
    .pub-venue-head { grid-template-columns: 88px 1fr; gap: 14px; }
    .pub-venue-initials { font-size: 1rem; }
    .pub-paper { padding: 16px; }
    .pub-paper.has-poster { grid-template-columns: 84px minmax(0, 1fr); gap: 14px; }
}
</style>

<script>
document.querySelectorAll('.pub-abs-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var open = btn.getAttribute('aria-expanded') !== 'true';
        document.getElementById(btn.getAttribute('aria-controls')).classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.textContent = open ? btn.dataset.labelOpen : btn.dataset.labelClosed;
    });
});
</script>
