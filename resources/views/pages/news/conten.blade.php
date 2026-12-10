<!-- ==========================================================
     NEV NEWS & COMMUNITY CSR DASHBOARD
     100% Replication of Reference Layout in Dark Mode (NEV Theme)
     Typography: Inter (Matches Web NEV)
     ========================================================== -->

<!-- ==========================================================
     TOP BANNER: TICKER STRIP + PHOTO BANNER WITH "NEWS"
     100% Full-Width Mentok Kanan Kiri & NEWS di Tengah
     ========================================================== -->
<header class="ref-banner-header">
    <!-- Top Running Marquee Strip (Red with Left Blue Accent) -->
    <div class="banner-top-strip">
        <div class="strip-blue-accent"></div>
        <div class="strip-red-marquee">
            <div class="marquee-text-track">
                <span class="mq-group"><span class="mq-item">Latest from NEV</span><span class="mq-item">Study visits, knowledge-sharing sessions, bootcamps and research expos</span><span class="mq-item">Documentation of our laboratory activities</span></span>
                <span class="mq-group" aria-hidden="true"><span class="mq-item">Latest from NEV</span><span class="mq-item">Study visits, knowledge-sharing sessions, bootcamps and research expos</span><span class="mq-item">Documentation of our laboratory activities</span></span>
            </div>
        </div>
    </div>

    <!-- Photo Banner with Dark Overlay & Centered "NEWS" -->
    <div class="banner-photo-wrap">
        <img src="{{ $featured?->gambar_url ?? asset('images/brand/og-image.jpg') }}" alt="" class="banner-bg-img" fetchpriority="high" decoding="async">
        <div class="banner-dark-overlay"></div>

        <div class="banner-news-title-box">
            <h1 class="banner-news-text">NEWS</h1>
        </div>
    </div>
</header>

<div class="ref-news-wrapper">

    <!-- ==========================================================
         MAIN CONTENT CONTAINER (100% REPLICATION OF REFERENCE)
         ========================================================== -->
    <main class="ref-main-content">

        <!-- ======================================================
             SECTION 1: NEWS (1 UNIFIED CARD - AGENDA RESMI NEV)
             ====================================================== -->
@php $tagColor = fn ($k) => ['coral','green','purple'][crc32(mb_strtoupper((string) $k)) % 3]; @endphp
        @if($featured)
        <section class="news-unified-card nev-card">
            <!-- LEFT: Hero dengan auto-slider foto berita utama -->
            <article class="unified-hero-pane news-open-modal" data-id="{{ $featured->id }}">
                @php
                    $slides = collect([$featured->gambar_url])
                        ->merge($featured->konten->where('tipe', 'image')->map->file_url)
                        ->filter()->unique()->take(4)->values();
                @endphp
                <div class="hero-slider-track" id="heroPhotoSlider">
                    @foreach($slides as $i => $img)
                    <div class="hero-slide-item {{ $i === 0 ? 'slide-active' : '' }}">
                        <img src="{{ $img }}" alt="" class="hero-backdrop-blur" aria-hidden="true" {!! $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' !!} decoding="async">
                        <img src="{{ $img }}" alt="{{ $featured->judul }} — foto {{ $i + 1 }}" class="unified-hero-img" {!! $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' !!} decoding="async">
                    </div>
                    @endforeach
                </div>

                @if($slides->count() > 1)
                <div class="hero-slider-controls">
                    <div class="hero-slider-dots">
                        @foreach($slides as $i => $img)
                        <span class="slider-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
                        @endforeach
                    </div>
                    <span class="slider-counter" id="heroSliderCounter">1 / {{ $slides->count() }}</span>
                </div>
                @endif

                <div class="unified-hero-overlay"></div>

                <div class="unified-hero-content">
                    <div class="featured-tag-row">
                        <span class="nev-tag">{{ mb_strtoupper($featured->kategori ?? 'NEWS') }}</span>
                        <span class="featured-date">{{ mb_strtoupper($featured->tanggal?->translatedFormat('d M Y') ?? '') }}</span>
                    </div>

                    <h2 class="featured-title">{{ $featured->judul }}</h2>

                    <p class="featured-desc" lang="id">{{ $featured->ringkasan }}</p>

                    <a href="{{ url('/news/'.$featured->id) }}" class="nev-btn nev-btn-primary nev-btn-sm">Read more</a>
                </div>
            </article>

            <!-- RIGHT: daftar berita lainnya -->
            <div class="unified-list-pane">
                @foreach($others as $n)
                <a href="{{ url('/news/'.$n->id) }}" class="unified-row-item news-open-modal" data-reveal data-id="{{ $n->id }}">
                    <div class="stacked-thumb-wrap nev-zoom">
                        <img loading="lazy" decoding="async" src="{{ $n->gambar_url }}" alt="{{ $n->judul }}" class="stacked-thumb">
                        <span class="nev-tag">{{ mb_strtoupper(\Illuminate\Support\Str::limit($n->kategori ?? 'NEWS', 16, '')) }}</span>
                    </div>
                    <div class="stacked-content">
                        <h3 class="stacked-title">{{ $n->judul }}</h3>
                        <span class="stacked-date">{{ mb_strtoupper($n->tanggal?->translatedFormat('d M Y') ?? '') }} • <span class="row-read-more nev-link">Details</span></span>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @else
        <section class="news-unified-card" style="display:block;padding:48px 24px;text-align:center;">
            <p style="margin:0;color:var(--nev-muted);">No news published yet.</p>
        </section>
        @endif


        <!-- ======================================================
             SECTION 2: AGENDA & JADWAL KEGIATAN LAB (PERSIS REFERENSI)
             ====================================================== -->
        <section class="agenda-exact-section">
            <div class="agenda-exact-card nev-card">
                
                <!-- TOP HEADER BAR -->
                <div class="agenda-exact-header">
                    <div class="agenda-title-wrap">
                        <span class="agenda-glow-dot"></span>
                        <h2 class="agenda-main-title">LAB EVENTS &amp; SCHEDULE</h2>
                        <span class="nev-tag">NEV 2026</span>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="agenda-filter-tabs">
                        <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm agenda-tab-btn active" data-filter="all">All</button>
                        <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm agenda-tab-btn" data-filter="workshop">Workshop</button>
                        <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm agenda-tab-btn" data-filter="pelatihan">Lab Training</button>
                        <button type="button" class="nev-btn nev-btn-secondary nev-btn-sm agenda-tab-btn" data-filter="event">Public Events</button>
                    </div>
                </div>

                <!-- 2 COLUMNS: CALENDAR + AGENDA LIST -->
                <div class="agenda-exact-body">
                    
                    <!-- LEFT COLUMN: CALENDAR -->
                    <div class="agenda-cal-box">
                        <div class="agenda-cal-nav">
                            <button type="button" class="cal-nav-btn" id="calPrevBtn" aria-label="Previous month">«</button>
                            <span class="cal-month-heading" id="calMonthDisplay">OCTOBER, 2026</span>
                            <button type="button" class="cal-nav-btn" id="calNextBtn" aria-label="Next month">»</button>
                        </div>

                        <div class="cal-weekdays-row">
                            <span>SUN</span><span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span><span>SAT</span>
                        </div>

                        <div class="cal-grid-cells" id="calDatesGrid">
                            <!-- Dynamic Calendar Cells via JS -->
                        </div>

                        <!-- Calendar Legend -->
                        <div class="cal-legend-exact">
                            <span class="legend-item"><span class="dot-color dot-green"></span> Workshop &amp; Expo</span>
                            <span class="legend-item"><span class="dot-color dot-purple"></span> Training &amp; Retreat</span>
                            <span class="legend-item"><span class="dot-color dot-coral"></span> Events / Study Visits</span>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: LAB EVENT LIST -->
                    <div class="agenda-list-box">
                        <div class="agenda-list-topbar">
                            <div class="list-heading-wrap">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <span>LAB EVENT LIST</span>
                            </div>
                            <span class="nev-tag" id="agendaCountDisplay">{{ $agenda->count() }} {{ \Illuminate\Support\Str::plural('Event', $agenda->count()) }}</span>
                        </div>

                        <div class="agenda-items-container" id="agendaItemsContainer">
                            
                            @forelse($agenda as $ag)
                            <article class="agenda-row-card" data-category="{{ $ag->kategori }}" data-day="{{ $ag->tanggal->day }}" data-month="{{ $ag->tanggal->month - 1 }}" data-year="{{ $ag->tanggal->year }}">
                                <div class="agenda-date-square">
                                    <span class="agenda-day-big">{{ $ag->tanggal->format('d') }}</span>
                                    <span class="agenda-month-sub">{{ mb_strtoupper($ag->tanggal->translatedFormat('M')) }}</span>
                                </div>
                                <div class="agenda-info-wrap">
                                    <div class="agenda-tag-line">
                                        <span class="nev-tag">{{ mb_strtoupper($ag->label ?: $ag->kategori) }}</span>
                                        @if($ag->waktu)<span class="agenda-time-text">{{ $ag->waktu }}</span>@endif
                                    </div>
                                    <h4 class="agenda-row-title">{{ $ag->judul }}</h4>
                                    @if($ag->lokasi)<span class="agenda-loc-text"><svg class="nev-ic" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg> {{ $ag->lokasi }}</span>@endif
                                </div>
                                @if($ag->news_id)
                                <a href="{{ url('/news/'.$ag->news_id) }}" class="nev-btn nev-btn-secondary nev-btn-sm agenda-detail-btn" title="Open event details">Details</a>
                                @endif
                            </article>
                            @empty
                            <p style="margin:0;padding:24px;color:var(--nev-muted);">No events scheduled yet.</p>
                            @endforelse

                        </div>
                    </div>

                </div>
            </div>
        </section>




    </main>

    <!-- ==========================================================
         INTERACTIVE MODAL: DETAIL READING
         ========================================================== -->
    <div class="modal-backdrop-custom" id="newsArticleModal" style="display: none;">
        <div class="modal-dialog-custom">
            <div class="modal-header-custom">
                <div class="modal-badge-group">
                    <span class="modal-cat-badge" id="modalCategory">POPULAR</span>
                    <span class="modal-date-text" id="modalDate">NOV 25, 2018</span>
                </div>
                <button type="button" class="modal-close-btn" id="modalCloseBtn" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body-custom">
                <img loading="lazy" decoding="async" id="modalImage" src="" alt="News Image" class="modal-article-img" style="display: none;">
                <h3 class="modal-article-title" id="modalTitle">Article Title</h3>
                <div class="modal-article-content" id="modalContent"></div>
                <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nev-line); display: flex; justify-content: flex-end;">
                    <a id="modalDetailLink" href="{{ url('/news/1') }}" class="green-link" style="font-size: 0.82rem; font-weight: 700; text-decoration: none;">Open Full News Page &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================
         INTERACTIVE MODAL: ADD EVENT
         ========================================================== -->
    <div class="modal-backdrop-custom" id="addEventModal" style="display: none;">
        <div class="modal-dialog-custom" style="max-width: 520px;">
            <div class="modal-header-custom">
                <h4 style="margin: 0; font-size: 1.12rem; font-weight: 700; color: var(--nev-ink);">+ Add New Event</h4>
                <button type="button" class="modal-close-btn" id="addEventCloseBtn" aria-label="Close">&times;</button>
            </div>
            <form id="addEventForm" class="modal-body-custom">
                <div class="form-group-custom">
                    <label>Event Title</label>
                    <input type="text" id="inputEventTitle" placeholder="e.g. Help the children" required class="input-custom">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label>Date (e.g. 24)</label>
                        <input type="text" id="inputEventDay" placeholder="24" required class="input-custom">
                    </div>
                    <div class="form-group-custom">
                        <label>Month (e.g. SEP)</label>
                        <input type="text" id="inputEventMonth" placeholder="SEP" required class="input-custom">
                    </div>
                </div>
                <div class="form-group-custom">
                    <label>Time &amp; Location</label>
                    <input type="text" id="inputEventMeta" placeholder="9.00 AM - 1.00PM / Location : Jakarta" required class="input-custom">
                </div>
                <div class="form-group-custom">
                    <label>Short Description</label>
                    <textarea id="inputEventDesc" rows="3" placeholder="Short event description..." class="input-custom"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn-cancel-custom" id="addEventCancelBtn">Cancel</button>
                    <button type="submit" class="btn-submit-custom">Save Event</button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- ==========================================================
     CSS STYLES: 100% MATCHING REFERENCE WITH DARK NEV THEME
     & SOFT/FADED HOVER EFFECT (NO SUDDEN RED BORDERS)
     ========================================================== -->
<style>
/* CSS VARIABLES — MATCHING MODULES PALETTE & CONSISTENT TYPOGRAPHY */
:root {
    --n-bg-dark: var(--nev-bg);
    --n-card-bg: var(--nev-surface);
    --n-card-inner: var(--nev-surface-2);
    --n-card-border: var(--nev-line);
    --n-text-white: var(--nev-ink);
    --n-text-muted: var(--nev-muted);
    --n-text-dim: var(--nev-muted);
    --n-red-brand: var(--nev-accent);
    --n-red-header: #99001b;
    --n-purple-header: #4c1d95;
    --n-navy-header: #1e3a8a;
    --n-font: var(--nev-font);

    /* Typographic Hierarchy (Konsisten & Proporsional) */
    --font-heading-main: clamp(1.8rem, 3.2vw, 2.3rem);
    --font-subbab: 1.15rem;
    --font-subbab-card: 1.1rem;
    --font-title-hero: clamp(1.2rem, 1.5vw, 1.35rem);
    --font-title-card: 0.92rem;
    --font-body: 0.85rem;
    --font-meta: 0.78rem;
    --font-badge: 0.68rem;
}

/* BASE WRAPPER (Lebar & Margin Persis Sama dengan Navbar: max-width 1180px) */
.ref-news-wrapper {
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    font-family: var(--n-font);
    color: var(--n-text-white);
    padding: 0 16px 50px;
    box-sizing: border-box;
}

/* ============================================================
   1. TOP BANNER HEADER (100% FULL WIDTH MENTOK KANAN KIRI)
   ============================================================ */
.ref-banner-header {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    margin-top: -10px;
    margin-bottom: 32px;
    border-radius: 0;
    overflow: hidden;
    box-shadow: 0 12px 35px rgb(var(--nev-shadow-rgb) / 0.108);
    border: none;
    border-bottom: 1px solid var(--nev-line);
    background: var(--nev-bg);
}

/* Top Strip (Blue Accent + Red Marquee) */
.banner-top-strip {
    display: flex;
    height: 38px;
    width: 100%;
    background: var(--nev-accent);
    position: relative;
    overflow: hidden;
    align-items: center;
}

.strip-blue-accent {
    width: 44px;
    height: 100%;
    background: var(--nev-surface-2);
    clip-path: polygon(0 0, 100% 0, 52% 100%, 0% 100%);
    flex-shrink: 0;
    z-index: 2;
}

.strip-red-marquee {
    flex: 1;
    overflow: hidden;
    white-space: nowrap;
    display: flex;
    align-items: center;
    background: linear-gradient(90deg, var(--nev-accent) 0%, var(--nev-accent) 100%);
    padding: 0 12px;
}

.marquee-text-track {
    display: inline-block;
    color: #fff;
    font-size: var(--font-body, 0.85rem);
    font-weight: 600;
    letter-spacing: 0.02em;
    animation: bannerMarqueeScroll 32s linear infinite;
}
.mq-group { display: inline-block; }
.mq-item { display: inline-block; }
.mq-item::after {
    content: "";
    display: inline-block;
    width: 1px;
    height: 0.9em;
    margin: 0 28px;
    background: rgba(255, 255, 255, 0.55);
    vertical-align: -0.1em;
}
.marquee-text-track:hover {
    animation-play-state: paused;
}
@keyframes bannerMarqueeScroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* Photo Banner with Dark Overlay & Centered "NEWS" */
.banner-photo-wrap {
    position: relative;
    width: 100%;
    height: clamp(230px, 26vw, 300px);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--nev-bg);
}

.banner-bg-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    filter: brightness(0.75);
    transform: scale(1.02);
}

.banner-dark-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(10, 11, 13, 0.35) 0%, rgba(10, 11, 13, 0.6) 100%);
    pointer-events: none;
}

/* Centered NEWS Title (Ditempatkan di bagian atas agar pas di atas card overlap) */
.banner-news-title-box {
    position: absolute;
    top: 28%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 5;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    margin: 0;
    padding: 0;
    background: transparent;
    border: none;
}

.banner-news-text {
    font-size: var(--font-heading-main, clamp(1.8rem, 3.2vw, 2.3rem));
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.5px;
    color: #fff;
    margin: 0;
    text-align: center;
    text-transform: uppercase;
    text-shadow: 0 2px 12px rgba(10, 11, 13, 0.5);
}


/* ============================================================
   2. MAIN CONTENT LAYOUT
   ============================================================ */
.ref-main-content {
    display: flex;
    flex-direction: column;
    gap: 26px;
}

/* ============================================================
   HOVER BEHAVIOR SPECIFICATION (AS REQUESTED):
   "hovernya jangan selalu tbtb ada border merah, kasih yang misal 
   pas kursornya diarahin ke card nanti jadinya warnanya lebih pudar 
   atau gimana gitu."
   Smooth background transition to softer/faded tint, gentle brightness,
   no abrupt red borders!
   ============================================================ */
.news-unified-card,
.panel-card,
.event-item,
.bottom-card,
.upcoming-accordion-item {
    transition: background-color 0.28s ease, 
                opacity 0.28s ease, 
                transform 0.28s ease, 
                box-shadow 0.28s ease, 
                border-color 0.28s ease;
}

/* ============================================================
   SECTION 1: UNIFIED NEWS SHOWCASE CARD (100% PERSIS REFERENSI)
   1 Card Tunggal: Hero Full-Bleed Kiri & 5 Baris List di Kanan
   ============================================================ */
.news-unified-card {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    width: 100%;
    margin-top: -150px;
    margin-bottom: 0;
    -webkit-
    overflow: hidden;
    position: relative;
    z-index: 10;
}

/* Left Hero: Full bleed image with bottom overlay text */
.unified-hero-pane {
    position: relative;
    min-height: 440px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    overflow: hidden;
    cursor: pointer;
    background: var(--nev-bg);
}

/* 4-PHOTO AUTO SLIDER ENGINE (UNCROPPED) */
.hero-slider-track {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.hero-slide-item {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.85s ease-in-out, visibility 0.85s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.hero-slide-item.slide-active {
    opacity: 1;
    visibility: visible;
}

.hero-backdrop-blur {
    display: none;
}

.hero-slide-item .unified-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    z-index: 1;
    transition: transform 0.6s ease;
}

.unified-hero-pane:hover .hero-slide-item.slide-active .unified-hero-img {
    transform: scale(1.03);
}

.hero-slider-controls {
    position: absolute;
    top: 14px;
    right: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 5;
    background: rgba(10, 11, 13, 0.55);
    padding: 5px 10px;
    border-radius: 8px;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.25);
}

.hero-slider-dots {
    display: flex;
    align-items: center;
    gap: 5px;
}

.slider-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.55);
    cursor: pointer;
    transition: all 0.28s ease;
}

.slider-dot.active {
    width: 18px;
    border-radius: 8px;
    background: var(--n-red-brand, var(--nev-accent));
}

.slider-counter {
    font-size: 0.72rem;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.04em;
}

.unified-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgb(var(--nev-ink-rgb) / 0) 0%, rgba(10, 11, 13, 0.25) 40%, rgba(10, 11, 13, 0.8) 80%, rgba(10, 11, 13, 0.92) 100%);
    pointer-events: none;
    z-index: 1;
}

.unified-hero-content {
    position: relative;
    z-index: 2;
    padding: 22px 24px 18px;
}

.featured-tag-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.featured-date {
    font-size: var(--font-meta, 0.78rem);
    font-weight: 600;
    color: rgba(255, 255, 255, 0.85);
}

.featured-title {
    font-size: var(--font-title-hero, clamp(1.2rem, 1.5vw, 1.35rem));
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 8px;
    color: #fff;
}

.featured-desc {
    font-size: var(--font-body, 0.85rem);
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.88);
    margin: 0 0 12px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Right Pane: Max 5 rows visible, scrollable if > 5 items */
.unified-list-pane {
    background: rgb(var(--nev-ink-rgb) / 0.054);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-left: 1px solid var(--nev-line);
    display: flex;
    flex-direction: column;
    height: 440px;
    max-height: 440px;
    overflow-y: scroll;
    overflow-x: hidden;
    padding-right: 4px;
}

/* Custom Scrollbar persis seperti Section Agenda (Image Referensi User) */
.unified-list-pane::-webkit-scrollbar {
    width: 6px;
}

.unified-list-pane::-webkit-scrollbar-track {
    background: var(--nev-surface);
    border-radius: 4px;
    margin: 8px 0;
}

.unified-list-pane::-webkit-scrollbar-thumb {
    background: rgba(56, 189, 248, 0.35);
    border-radius: 4px;
}

.unified-list-pane::-webkit-scrollbar-thumb:hover {
    background: rgba(56, 189, 248, 0.7);
}

/* Firefox Fallback */
@supports not selector(::-webkit-scrollbar) {
    .unified-list-pane {
        scrollbar-width: thin;
        scrollbar-color: rgba(56, 189, 248, 0.4) rgb(var(--nev-ink-rgb) / 0.024);
    }
}

.unified-row-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 10px 18px;
    border-bottom: 1px solid var(--nev-line);
    height: 88px;
    min-height: 88px;
    max-height: 88px;
    box-sizing: border-box;
    flex-shrink: 0;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    transition: background-color 0.25s ease;
}

.unified-row-item:last-child {
    border-bottom: none;
}

/* Faded hover on each row (No Red Border!) */
.unified-row-item:hover {
    background: var(--nev-surface);
    color: inherit;
}

.unified-row-item:hover .stacked-title {
    color: var(--nev-accent-text);
}

.unified-row-item:hover .row-read-more {
    color: var(--nev-accent-text);
    padding-left: 2px;
}

.stacked-thumb-wrap {
    position: relative;
    width: 68px;
    height: 68px;
    aspect-ratio: 1 / 1;
    flex-shrink: 0;
    border-radius: 5px;
    overflow: hidden;
}

.stacked-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tag-magenta,
.tag-blue,
.tag-teal,
.tag-green,
.tag-purple,
.tag-coral,
.tag-orange,
.tag-amber {
    background: rgb(var(--nev-ink-rgb) / 0.106);
    border-top: 1px solid var(--nev-line);
    color: var(--nev-ink);
}
.stacked-row-card:hover .stacked-badge {
    color: var(--nev-accent-strong);
    border-top-color: var(--nev-line-strong);
}

.stacked-content {
    flex: 1;
    min-width: 0;
}

.stacked-title {
    font-size: var(--font-title-card, 0.92rem);
    font-weight: 700;
    line-height: 1.4;
    margin: 0 0 4px;
    color: var(--nev-ink);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

@media (max-width: 768px) { .stacked-title { -webkit-line-clamp: 3; } }

.stacked-date {
    font-size: var(--font-meta, 0.76rem);
    font-weight: 600;
    color: var(--n-text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
}

.row-read-more {
    color: var(--nev-ink-2);
    font-size: 0.74rem;
    font-weight: 700;
    transition: all 0.2s ease;
}


/* ============================================================
   AGENDA & JADWAL KEGIATAN LAB (PERSIS REFERENSI USER)
   ============================================================ */
.agenda-exact-section {
    width: 100%;
    margin-top: 0;
}

.agenda-exact-card {
    -webkit-
    overflow: hidden;
}

/* Header */
.agenda-exact-header {
    background: rgb(var(--nev-ink-rgb) / 0.048);
    border-bottom: 1px solid var(--nev-line);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.agenda-title-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}

.agenda-glow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 10px rgb(var(--nev-shadow-rgb) / 0.06);
    flex-shrink: 0;
}

.agenda-main-title {
    font-size: var(--font-subbab, 1.15rem);
    font-weight: 800;
    color: var(--nev-ink);
    margin: 0;
    letter-spacing: 0.02em;
}

/* Filter Tabs */
.agenda-filter-tabs {
    display: flex;
    align-items: center;
    background: var(--nev-bg);
    padding: 3px;
    border-radius: 8px;
    border: 1px solid var(--nev-line);
    gap: 4px;
}

/* 2-Columns Body */
.agenda-exact-body {
    display: grid;
    grid-template-columns: 0.88fr 1.32fr;
    gap: 26px;
    padding: 24px;
}

@media (max-width: 992px) {
    .agenda-exact-body {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 16px;
    }
}

.agenda-exact-body > * { min-width: 0; }

@media (max-width: 640px) {
    .agenda-exact-header { padding: 14px 16px; }
    .agenda-filter-tabs { width: 100%; flex-wrap: wrap; }
    .agenda-filter-tabs .nev-btn { flex: 1 1 auto; padding-left: 10px; padding-right: 10px; white-space: nowrap; }
    .agenda-exact-body { padding: 12px; }
    .agenda-cal-box { padding: 14px 12px; }
    .cal-grid-cells { column-gap: 2px; row-gap: 6px; }
}

/* Left Calendar Box */
.agenda-cal-box {
    background: rgb(var(--nev-ink-rgb) / 0.042);
    border: 1px solid var(--nev-line);
    border-radius: 12px;
    padding: 20px 22px;
}

.agenda-cal-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.cal-nav-btn {
    min-width: 40px; min-height: 40px;
    background: transparent;
    border: none;
    color: var(--nev-muted);
    font-size: 1.25rem;
    font-weight: 700;
    cursor: pointer;
    padding: 0 6px;
    transition: transform 0.2s ease, opacity 0.2s ease;
}

.cal-nav-btn:hover {
    opacity: 0.8;
    transform: scale(1.15);
}

.cal-month-heading {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--nev-muted);
    letter-spacing: 0.04em;
}

.cal-weekdays-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-size: var(--font-meta, 0.75rem);
    font-weight: 700;
    color: var(--nev-muted);
    padding-bottom: 10px;
    border-bottom: 1px solid var(--nev-line);
    margin-bottom: 10px;
}

.cal-grid-cells {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    row-gap: 8px;
    column-gap: 4px;
    text-align: center;
}

.cal-day-cell {
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 0.86rem;
    font-weight: 600;
    color: var(--nev-muted);
    border-radius: 50%;
    cursor: pointer;
    position: relative;
    transition: all 0.2s ease;
    width: 36px;
    height: 36px;
    margin: 0 auto;
}

.cal-day-cell:hover {
    background: var(--nev-surface-2);
    color: var(--nev-ink);
}

.cal-day-cell.empty {
    cursor: default;
    background: transparent !important;
}

/* Selected state */
.cal-day-cell.selected {
    background: var(--nev-surface-2) !important;
    color: var(--nev-ink) !important;
    font-weight: 800;
    box-shadow: 0 0 14px rgb(var(--nev-shadow-rgb) / 0.036);
}

/* Today indicator */
.cal-day-cell.is-today {
    border: 1.5px solid #38bdf8 !important;
    color: var(--nev-muted);
    font-weight: 800;
}

.cal-day-cell.is-today.selected {
    background: var(--nev-surface-2) !important;
    border-color: #38bdf8 !important;
    color: var(--nev-ink) !important;
    box-shadow: 0 0 16px rgb(var(--nev-shadow-rgb) / 0.042);
}

/* Event marker dots */
.cal-day-cell.has-dot::after {
    content: "";
    position: absolute;
    bottom: 3px;
    width: 4px;
    height: 4px;
    border-radius: 50%;
}

.cal-day-cell.dot-workshop::after,
.cal-day-cell.dot-pelatihan::after,
.cal-day-cell.dot-event::after {
    background: var(--nev-accent);
    box-shadow: none;
}

/* In selected cell, adjust dot position */
.cal-day-cell.selected::after {
    background: var(--nev-surface) !important;
    box-shadow: 0 0 4px rgb(var(--nev-shadow-rgb) / 0.06) !important;
}

/* Legend */
.cal-legend-exact {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid var(--nev-line);
    font-size: var(--font-meta, 0.75rem);
    color: var(--nev-muted);
    flex-wrap: wrap;
}

.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.dot-color {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    background: var(--nev-accent);
    box-shadow: none;
}

/* Right Agenda List Box */
.agenda-list-box {
    display: flex;
    flex-direction: column;
}

.agenda-list-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.list-heading-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: var(--font-subbab-card, 1.1rem);
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: 0.02em;
}

.list-heading-wrap svg {
    color: var(--nev-muted);
}

.agenda-items-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 400px;
    overflow-y: auto;
    padding-right: 6px;
}

.agenda-items-container::-webkit-scrollbar {
    width: 5px;
}

.agenda-items-container::-webkit-scrollbar-track {
    background: var(--nev-surface);
    border-radius: 4px;
}

.agenda-items-container::-webkit-scrollbar-thumb {
    background: rgba(56, 189, 248, 0.3);
    border-radius: 4px;
}

.agenda-items-container::-webkit-scrollbar-thumb:hover {
    background: rgba(56, 189, 248, 0.6);
}

.agenda-row-card {
    background: rgb(var(--nev-ink-rgb) / 0.042);
    border: 1px solid var(--nev-line);
    border-radius: 10px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 18px;
    transition: all 0.22s ease;
    cursor: pointer;
}

.agenda-row-card:hover {
    background: var(--nev-surface);
    border-color: var(--nev-line);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgb(var(--nev-shadow-rgb) / 0.063);
}

.agenda-row-card.card-highlight {
    background: var(--nev-surface-2);
    border-color: var(--nev-line-strong);
    box-shadow: 0 0 16px rgb(var(--nev-shadow-rgb) / 0.021);
}

.agenda-date-square {
    width: 52px;
    height: 56px;
    border-radius: 8px;
    border: 1px solid var(--nev-line);
    background: var(--nev-bg);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.agenda-day-big {
    font-size: 1.22rem;
    font-weight: 800;
    color: var(--nev-ink);
    line-height: 1;
}

.agenda-month-sub {
    font-size: 0.7rem;
    font-weight: 800;
    color: var(--nev-muted);
    margin-top: 3px;
    letter-spacing: 0.05em;
}

.agenda-info-wrap {
    flex: 1;
    min-width: 0;
}

.agenda-tag-line {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 3px;
}

/* Card Category Left Accent & Month Color (Warna Seragam Per Kategori) */
.agenda-row-card[data-category="workshop"],
.agenda-row-card[data-category="pelatihan"],
.agenda-row-card[data-category="event"] {
    border-left: 3.5px solid var(--nev-line);
}
.agenda-row-card:hover {
    border-left-color: var(--nev-line-strong) !important;
}
.agenda-row-card .agenda-date-square {
    border-color: var(--nev-line);
}
.agenda-row-card:hover .agenda-date-square {
    border-color: var(--nev-line-strong);
}
.agenda-row-card .agenda-month-sub {
    color: var(--nev-muted);
}
.agenda-row-card:hover .agenda-month-sub {
    color: var(--nev-accent-strong);
}

.badge-workshop,
.badge-pelatihan,
.badge-event {
    background: var(--nev-surface);
    border: 1px solid var(--nev-line);
    color: var(--nev-ink);
    transition: all 0.2s ease;
}

.agenda-row-card:hover .badge-workshop,
.agenda-row-card:hover .badge-pelatihan,
.agenda-row-card:hover .badge-event {
    border-color: var(--nev-line-strong);
    color: var(--nev-accent-strong);
    background: var(--nev-surface-2);
}

.agenda-time-text {
    font-size: var(--font-meta, 0.78rem);
    color: var(--nev-muted);
    font-weight: 500;
}

.agenda-row-title {
    font-size: var(--font-title-card, 0.92rem);
    font-weight: 700;
    color: var(--nev-ink);
    margin: 3px 0 4px;
    letter-spacing: -0.01em;
    line-height: 1.4;
}

.agenda-loc-text .nev-ic { vertical-align: -2px; margin-right: 2px; }
.agenda-loc-text {
    font-size: var(--font-meta, 0.78rem);
    color: var(--nev-muted);
    font-weight: 500;
    display: block;
}


/* ============================================================
   SECTION 3: BOTTOM ROW (TESTIMONIAL + SUCCESS + LESSONS)
   ============================================================ */
.ref-bottom-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 24px;
}

.bottom-card {
    background: var(--n-card-bg);
    border: 1px solid var(--n-card-border);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgb(var(--nev-shadow-rgb) / 0.072);
    display: flex;
    flex-direction: column;
}
/* Faded / Softer Tint on Hover (No Red Border!) */
.bottom-card:hover {
    background: var(--nev-surface-2);
    opacity: 0.94;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgb(var(--nev-shadow-rgb) / 0.09);
}

/* Card 1: Testimonial */
.testimonial-card {
    padding: 20px;
    justify-content: space-between;
}
.testimonial-text {
    font-size: var(--font-body, 0.85rem);
    line-height: 1.6;
    color: var(--n-text-muted);
    font-style: italic;
    margin: 0 0 18px;
}
.testimonial-author {
    display: flex;
    align-items: center;
    gap: 12px;
    border-top: 1px solid var(--nev-line);
    padding-top: 14px;
}
.author-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 1.5px solid var(--nev-line-strong);
}
.author-info {
    min-width: 0;
}
.author-name {
    font-size: 0.9rem;
    font-weight: 800;
    color: var(--nev-ink);
    margin: 0 0 2px;
}
.author-role {
    font-size: var(--font-meta, 0.76rem);
    color: var(--n-text-muted);
    margin: 0;
}

/* Card 2: Success Stories */
.success-stories-card {
    padding: 16px 20px 20px;
}
.success-title {
    font-size: var(--font-subbab-card, 1.1rem);
    font-weight: 800;
    color: var(--nev-muted);
    margin: 0 0 14px;
    letter-spacing: 0.02em;
}
.success-banner {
    position: relative;
    border-radius: 6px;
    overflow: hidden;
    height: 160px;
    background: var(--nev-bg);
}
.success-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.success-stories-card:hover .success-img {
    transform: scale(1.03);
}
.success-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgb(var(--nev-ink-rgb) / 0.102) 100%);
    display: flex;
    align-items: flex-end;
    padding: 12px;
}
.success-caption {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--nev-ink);
}

/* Card 3: Lessons Learned */
.red-header {
    background: linear-gradient(90deg, var(--nev-surface) 0%, var(--nev-accent) 100%);
    padding: 10px 16px;
}
.lessons-title {
    font-size: var(--font-subbab-card, 1.1rem);
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: 0.02em;
}
.lessons-body {
    padding: 16px;
    flex: 1;
}
.lessons-desc {
    font-size: var(--font-body, 0.85rem);
    line-height: 1.55;
    color: var(--nev-ink);
    margin: 0 0 8px;
    font-weight: 600;
}
.lessons-subdesc {
    font-size: var(--font-meta, 0.78rem);
    line-height: 1.45;
    color: var(--n-text-muted);
    margin: 0 0 6px;
}
.view-more-link {
    display: inline-block;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--nev-muted);
    text-decoration: none;
    margin: 10px 0 14px;
}
.view-more-link:hover {
    text-decoration: underline;
}
.lessons-author {
    display: flex;
    align-items: center;
    gap: 10px;
    border-top: 1px solid var(--nev-line);
    padding-top: 12px;
}
.messages-footer-bar {
    background: rgb(var(--nev-ink-rgb) / 0.054);
    border-top: 1px solid var(--nev-line);
    padding: 10px 16px;
    text-align: center;
}
.messages-text {
    font-size: var(--font-body, 0.85rem);
    font-weight: 800;
    color: var(--nev-muted);
    letter-spacing: 0.03em;
}


/* ============================================================
   MODALS (READ MORE & ADD EVENT)
   ============================================================ */
.modal-backdrop-custom {
    position: fixed;
    inset: 0;
    background: rgb(var(--nev-ink-rgb) / 0.094);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-dialog-custom {
    background: var(--nev-bg);
    border: 1px solid var(--nev-line);
    border-radius: 12px;
    width: 100%;
    max-width: 650px;
    box-shadow: 0 20px 50px rgb(var(--nev-shadow-rgb) / 0.126);
    overflow: hidden;
    animation: modalPop 0.24s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes modalPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

.modal-header-custom {
    padding: 14px 20px;
    background: var(--nev-bg);
    border-bottom: 1px solid var(--nev-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.modal-badge-group {
    display: flex;
    align-items: center;
    gap: 12px;
}
.modal-cat-badge {
    background: #16a34a;
    color: #fff;
    font-size: var(--font-badge, 0.68rem);
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 4px;
}
.modal-date-text {
    font-size: var(--font-meta, 0.78rem);
    color: var(--n-text-muted);
}
.modal-close-btn {
    background: transparent;
    border: none;
    color: var(--nev-ink);
    font-size: 1.5rem;
    cursor: pointer;
    line-height: 1;
    padding: 0;
}

.modal-body-custom {
    padding: 20px;
    max-height: 75vh;
    overflow-y: auto;
}
.modal-article-img {
    width: 100%;
    max-height: 280px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 16px;
}
.modal-article-title {
    font-size: 1.25rem;
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 12px;
    color: var(--nev-ink);
}
.modal-article-content {
    font-size: var(--font-body, 0.85rem);
    line-height: 1.65;
    color: var(--n-text-muted);
}

/* Forms */
.form-group-custom {
    margin-bottom: 14px;
}
.form-group-custom label {
    display: block;
    font-size: var(--font-meta, 0.78rem);
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--nev-ink);
}
.input-custom {
    width: 100%;
    background: var(--nev-bg);
    border: 1px solid var(--nev-line);
    border-radius: 6px;
    padding: 9px 12px;
    color: var(--nev-ink);
    font-size: var(--font-body, 0.85rem);
    box-sizing: border-box;
}
.input-custom:focus {
    outline: none;
    border-color: #38bdf8;
}
.btn-cancel-custom {
    background: transparent;
    border: 1px solid var(--nev-line-strong);
    color: var(--nev-ink);
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.82rem;
}
.btn-submit-custom {
    background: var(--nev-surface-2);
    border: none;
    color: var(--nev-ink);
    padding: 8px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.82rem;
    font-weight: 700;
}


/* ============================================================
   RESPONSIVE MEDIA QUERIES (MOBILE & TABLET OPTIMIZATION)
   - Width: 720px max-width on mobile/tablet (Persis seperti Beranda)
   - Proportional typography & touch-friendly tap targets
   ============================================================ */
@media (max-width: 992px) {
    .news-unified-card {
        grid-template-columns: 1fr;
        margin-top: -110px;
    }

    .ref-bottom-grid {
        grid-template-columns: 1fr;
    }

    .banner-news-text {
        font-size: 1.9rem;
    }

    .unified-hero-pane {
        min-height: 360px;
    }

    .unified-list-pane {
        border-left: none;
        border-top: 1px solid var(--nev-line);
        height: auto;
        max-height: 440px;
        overflow-y: scroll;
        padding-right: 4px;
    }
}

/* TABLET & MOBILE BREAKPOINT (768px — Identik dengan Menu Beranda) */
@media (max-width: 768px) {
    .ref-news-wrapper {
        max-width: 720px; /* Lebar maksimal 720px seragam dengan section Beranda */
        padding: 0 12px 40px;
    }

    .ref-main-content {
        gap: 20px;
    }

    /* Top Banner Header */
    .banner-photo-wrap {
        height: 180px;
    }

    .banner-news-text {
        font-size: 1.7rem;
    }

    .marquee-text-track {
        font-size: 0.8rem;
    }

    /* Section 1: Unified News Card */
    .news-unified-card {
        grid-template-columns: 1fr;
        margin-top: -85px;
    }

    .unified-hero-pane {
        min-height: 290px;
    }

    .unified-hero-content {
        padding: 16px 16px 14px;
    }

    .featured-tag-row {
        gap: 8px;
        margin-bottom: 6px;
    }

    .featured-title {
        font-size: 1.15rem;
        line-height: 1.35;
        margin-bottom: 6px;
    }

    .featured-desc {
        font-size: 0.82rem;
        line-height: 1.5;
        margin-bottom: 10px;
        -webkit-line-clamp: 2;
    }

    .unified-list-pane {
        border-left: none;
        border-top: 1px solid var(--nev-line);
        height: auto;
        max-height: 410px;
        overflow-y: scroll;
        padding-right: 3px;
    }

    .unified-row-item {
        padding: 11px 14px;
        gap: 12px;
        height: 82px;
        min-height: 82px;
        max-height: 82px;
        flex-shrink: 0;
    }

    .stacked-thumb-wrap {
        width: 60px;
        height: 60px;
    }

    .stacked-title {
        font-size: 0.86rem;
        line-height: 1.35;
        margin-bottom: 3px;
    }

    .stacked-date {
        font-size: 0.74rem;
    }

    /* Section 2: Agenda & Kalender Kegiatan */
    .agenda-exact-card {
    }

    .agenda-exact-header {
        padding: 14px 16px;
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .agenda-title-wrap {
        justify-content: flex-start;
    }

    .agenda-main-title {
        font-size: 1.05rem;
    }

    .agenda-filter-tabs {
        width: 100%;
        display: flex;
        overflow-x: auto;
        padding: 3px;
        gap: 3px;
        -webkit-overflow-scrolling: touch;
    }

    .agenda-filter-tabs::-webkit-scrollbar {
        display: none;
    }

    .agenda-exact-body {
        grid-template-columns: 1fr;
        gap: 18px;
        padding: 16px 14px;
    }

    .agenda-cal-box {
        padding: 14px 12px;
        border-radius: 10px;
    }

    .agenda-cal-nav {
        margin-bottom: 10px;
    }

    .cal-month-heading {
        font-size: 0.9rem;
    }

    .cal-weekdays-row {
        font-size: 0.7rem;
        padding-bottom: 8px;
        margin-bottom: 8px;
    }

    .cal-grid-cells {
        row-gap: 6px;
    }

    .cal-day-cell {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }

    .cal-legend-exact {
        margin-top: 14px;
        padding-top: 10px;
        font-size: 0.7rem;
        gap: 10px;
    }

    .agenda-list-topbar {
        margin-bottom: 12px;
    }

    .list-heading-wrap {
        font-size: 1rem;
    }

    .agenda-items-container {
        gap: 10px;
        max-height: 380px;
    }

    .agenda-row-card {
        padding: 12px 14px;
        gap: 12px;
        border-radius: 8px;
    }

    .agenda-date-square {
        width: 48px;
        height: 52px;
    }

    .agenda-day-big {
        font-size: 1.15rem;
    }

    .agenda-month-sub {
        font-size: 0.65rem;
    }

    .agenda-row-title {
        font-size: 0.88rem;
        line-height: 1.35;
    }

    .agenda-time-text,
    .agenda-loc-text {
        font-size: 0.74rem;
    }

    /* Section 3: Bottom Row Cards */
    .ref-bottom-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .bottom-card {
        border-radius: 10px;
    }

    .testimonial-card,
    .success-stories-card,
    .lessons-body {
        padding: 16px;
    }

    .success-title,
    .lessons-title {
        font-size: 1.02rem;
    }

    .testimonial-text,
    .lessons-desc {
        font-size: 0.82rem;
        line-height: 1.55;
    }

    .success-banner {
        height: 145px;
    }

    /* Modal Popup on Mobile */
    .modal-dialog-custom {
        max-width: 95vw;
        border-radius: 10px;
    }

    .modal-header-custom {
        padding: 12px 16px;
    }

    .modal-body-custom {
        padding: 16px;
    }

    .modal-article-title {
        font-size: 1.15rem;
    }

    .modal-article-content {
        font-size: 0.84rem;
    }
}

/* SMALL MOBILE (MAX-WIDTH 480px) */
@media (max-width: 480px) {
    .banner-photo-wrap {
        height: 155px;
    }

    .banner-news-text {
        font-size: 1.45rem;
    }

    .news-unified-card {
        margin-top: -65px;
    }

    .unified-hero-pane {
        min-height: 250px;
    }

    .featured-title {
        font-size: 1.05rem;
    }

    .cal-day-cell {
        width: 28px;
        height: 28px;
        font-size: 0.76rem;
    }

    .agenda-row-card {
        padding: 10px 12px;
        gap: 10px;
    }

    .row-read-more {
        display: none;
    }
}
</style>

<!-- ==========================================================
     INTERACTIVE JAVASCRIPT
     1. Interactive Monthly Calendar (Switch months, select date)
     2. Upcoming Training Accordion (Expand / Collapse)
     3. Article & Event Modals
     4. Dynamic "+ ADD" Event Handler
     ========================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ========================================================
       0. AUTO PHOTO SLIDER (HERO CARD - 4 FOTO STUDI BANDING)
       ======================================================== */
    const heroSlider = document.getElementById('heroPhotoSlider');
    if (heroSlider) {
        const slides = heroSlider.querySelectorAll('.hero-slide-item');
        const dots = document.querySelectorAll('.hero-slider-dots .slider-dot');
        const counter = document.getElementById('heroSliderCounter');
        let currentSlide = 0;
        let sliderTimer = null;
        const slideInterval = 3500; // 3.5 detik

        function goToSlide(idx) {
            slides.forEach((s, i) => {
                if (i === idx) s.classList.add('slide-active');
                else s.classList.remove('slide-active');
            });
            dots.forEach((d, i) => {
                if (i === idx) d.classList.add('active');
                else d.classList.remove('active');
            });
            if (counter) counter.textContent = (idx + 1) + ' / ' + slides.length;
            currentSlide = idx;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            goToSlide(next);
        }

        function startSlider() {
            stopSlider();
            sliderTimer = setInterval(nextSlide, slideInterval);
        }

        function stopSlider() {
            if (sliderTimer) {
                clearInterval(sliderTimer);
                sliderTimer = null;
            }
        }

        dots.forEach((dot, i) => {
            dot.addEventListener('click', function(e) {
                e.stopPropagation();
                goToSlide(i);
                startSlider();
            });
        });

        const heroPane = heroSlider.closest('.unified-hero-pane');
        if (heroPane) {
            heroPane.addEventListener('mouseenter', stopSlider);
            heroPane.addEventListener('mouseleave', startSlider);
        }

        startSlider();
    }

    /* ========================================================
       1. INTERACTIVE MONTHLY CALENDAR & AGENDA (2025 - 2026)
       Sinkronisasi Tanggal Real (Hari Ini) & Agenda Resmi NEV
       ======================================================== */
    const realToday = new Date();
    const realCurrentYear = realToday.getFullYear(); // 2026
    const realCurrentMonth = realToday.getMonth(); // 9 (Oktober, 0-indexed)
    const realCurrentDay = realToday.getDate(); // 30

    // Default kalender otomatis mengikuti tanggal real hari ini
    let currentYear = realCurrentYear;
    let currentMonth = realCurrentMonth;
    let selectedYear = realCurrentYear;
    let selectedMonth = realCurrentMonth;
    let selectedDay = realCurrentDay; // Default lingkaran biru di hari ini (30 Okt)

    const monthNames = [
        "JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE",
        "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVEMBER", "DECEMBER"
    ];

    // Events dots mapping: YYYY-MM-DD -> dot CSS class (Hanya Event Resmi & Real)
    const agendaEventDots = {
        '2026-10-29': 'dot-event',      // 29 Okt 2026: Open Recruitment NEV
        '2026-10-24': 'dot-workshop',   // 24 Okt 2026: Open Laboratory (Lab NETSEC)
        '2026-05-03': 'dot-event',      // 03 Mei 2026: Studi Banding UNSOED
        '2026-03-01': 'dot-workshop',   // 01 Mar 2026: Mini Research Expo HMTT
        '2026-02-28': 'dot-pelatihan',  // 28 Feb 2026: Bootcamp Mastering VPN
        '2026-02-15': 'dot-event',      // 15 Feb 2026: Pengmas LKS SMK 2026
        '2026-01-11': 'dot-pelatihan',  // 11 Jan 2026: Malam Keakraban
        '2025-12-13': 'dot-workshop',   // 13 Des 2025: Sharing Knowledge Adaptive
        '2025-12-12': 'dot-event',      // 12 Des 2025: Studi Banding Telkom Bandung
    };

    const calMonthDisplay = document.getElementById('calMonthDisplay');
    const calDatesGrid = document.getElementById('calDatesGrid');
    const calPrevBtn = document.getElementById('calPrevBtn');
    const calNextBtn = document.getElementById('calNextBtn');
    const agendaCards = document.querySelectorAll('.agenda-row-card');
    const agendaCountDisplay = document.getElementById('agendaCountDisplay');
    const filterTabs = document.querySelectorAll('.agenda-tab-btn');

    function renderCalendar() {
        if (!calDatesGrid || !calMonthDisplay) return;

        calMonthDisplay.textContent = `${monthNames[currentMonth]}, ${currentYear}`;
        calDatesGrid.innerHTML = '';

        // First day of month (0 = Sun, 1 = Mon, 2 = Tue, etc.)
        const firstDayIndex = new Date(currentYear, currentMonth, 1).getDay();
        // Total days in month
        const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

        // Empty cells before first day
        for (let i = 0; i < firstDayIndex; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'cal-day-cell empty';
            calDatesGrid.appendChild(emptyCell);
        }

        // Days
        for (let day = 1; day <= totalDays; day++) {
            const dayCell = document.createElement('div');
            dayCell.className = 'cal-day-cell';
            dayCell.textContent = day;

            const padMonth = String(currentMonth + 1).padStart(2, '0');
            const padDay = String(day).padStart(2, '0');
            const dateKey = `${currentYear}-${padMonth}-${padDay}`;

            // Add dot indicator if event exists in this date
            if (agendaEventDots[dateKey]) {
                dayCell.classList.add('has-dot', agendaEventDots[dateKey]);
            }

            // Real Today indicator
            if (currentYear === realCurrentYear && currentMonth === realCurrentMonth && day === realCurrentDay) {
                dayCell.classList.add('is-today');
                dayCell.setAttribute('title', 'Today');
            }

            // Selected cell state
            if (currentYear === selectedYear && currentMonth === selectedMonth && day === selectedDay) {
                dayCell.classList.add('selected');
            }

            dayCell.addEventListener('click', function() {
                document.querySelectorAll('.cal-day-cell').forEach(c => c.classList.remove('selected'));
                dayCell.classList.add('selected');
                selectedYear = currentYear;
                selectedMonth = currentMonth;
                selectedDay = day;

                // Sync with right agenda cards
                agendaCards.forEach(card => card.classList.remove('card-highlight'));
                const matchedCard = Array.from(agendaCards).find(card => {
                    const cardDay = parseInt(card.dataset.day, 10);
                    const cardMonth = parseInt(card.dataset.month, 10);
                    const cardYear = parseInt(card.dataset.year, 10);
                    return cardDay === day && cardMonth === currentMonth && cardYear === currentYear;
                });

                if (matchedCard) {
                    matchedCard.classList.add('card-highlight');
                    matchedCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            calDatesGrid.appendChild(dayCell);
        }
    }

    if (calPrevBtn) {
        calPrevBtn.addEventListener('click', function() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        });
    }

    if (calNextBtn) {
        calNextBtn.addEventListener('click', function() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        });
    }

    // Right agenda cards click interaction: clicks switch calendar to that event's month
    agendaCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.closest('.agenda-detail-btn')) return;

            agendaCards.forEach(c => c.classList.remove('card-highlight'));
            this.classList.add('card-highlight');

            const cardDay = parseInt(this.dataset.day, 10);
            const cardMonth = parseInt(this.dataset.month, 10);
            const cardYear = parseInt(this.dataset.year, 10);

            selectedYear = cardYear;
            selectedMonth = cardMonth;
            selectedDay = cardDay;

            if (currentYear !== cardYear || currentMonth !== cardMonth) {
                currentYear = cardYear;
                currentMonth = cardMonth;
                renderCalendar();
            } else {
                document.querySelectorAll('.cal-day-cell:not(.empty)').forEach(c => {
                    if (parseInt(c.textContent.trim(), 10) === cardDay) {
                        document.querySelectorAll('.cal-day-cell').forEach(cell => cell.classList.remove('selected'));
                        c.classList.add('selected');
                    }
                });
            }
        });
    });

    // Filter tabs interaction
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visibleCount = 0;

            agendaCards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (agendaCountDisplay) {
                agendaCountDisplay.textContent = `${visibleCount} ${visibleCount === 1 ? 'Event' : 'Events'}`;
            }
        });
    });

    // Initial render
    renderCalendar();


    /* ========================================================
       3. ARTICLE & EVENT MODALS
       ======================================================== */
    const articleModal = document.getElementById('newsArticleModal');
    const modalCategory = document.getElementById('modalCategory');
    const modalDate = document.getElementById('modalDate');
    const modalTitle = document.getElementById('modalTitle');
    const modalImage = document.getElementById('modalImage');
    const modalContent = document.getElementById('modalContent');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    // News Article Direct Navigation (Langsung Buka Halaman Detail Tanpa Modal Popup)
    document.querySelectorAll('.news-open-modal').forEach(item => {
        item.addEventListener('click', function(e) {
            // Jika klik indikator titik slider, jangan redirect
            if (e.target.closest('.slider-dot')) return;

            const articleId = this.dataset.id || '1';
            window.location.href = '{{ url("/news") }}/' + articleId;
        });
    });

    // Event Modal Triggers
    document.querySelectorAll('.event-open-modal').forEach(item => {
        item.addEventListener('click', function() {
            const title = this.dataset.title || '';
            const date = this.dataset.date || '';
            const time = this.dataset.time || '';
            const desc = this.dataset.desc || '';

            if (modalTitle) modalTitle.textContent = title;
            if (modalCategory) modalCategory.textContent = 'EVENT';
            if (modalDate) modalDate.textContent = date + ' • ' + time;
            if (modalContent) modalContent.innerHTML = `<p>${desc}</p><p><strong>Time &amp; Location:</strong> ${time}</p>`;

            if (modalImage) modalImage.style.display = 'none';
            if (articleModal) articleModal.style.display = 'flex';
        });
    });

    // Close Modals
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', function() {
            if (articleModal) articleModal.style.display = 'none';
        });
    }

    if (articleModal) {
        articleModal.addEventListener('click', function(e) {
            if (e.target === articleModal) {
                articleModal.style.display = 'none';
            }
        });
    }


    /* ========================================================
       4. DYNAMIC "+ ADD" EVENT MODAL
       ======================================================== */
    const addEventModal = document.getElementById('addEventModal');
    const openAddEventBtn = document.getElementById('openAddEventBtn');
    const addEventCloseBtn = document.getElementById('addEventCloseBtn');
    const addEventCancelBtn = document.getElementById('addEventCancelBtn');
    const addEventForm = document.getElementById('addEventForm');
    const eventsListContainer = document.getElementById('eventsListContainer');

    if (openAddEventBtn && addEventModal) {
        openAddEventBtn.addEventListener('click', function() {
            addEventModal.style.display = 'flex';
        });
    }

    function closeAddModal() {
        if (addEventModal) addEventModal.style.display = 'none';
        if (addEventForm) addEventForm.reset();
    }

    if (addEventCloseBtn) addEventCloseBtn.addEventListener('click', closeAddModal);
    if (addEventCancelBtn) addEventCancelBtn.addEventListener('click', closeAddModal);
    if (addEventModal) {
        addEventModal.addEventListener('click', function(e) {
            if (e.target === addEventModal) closeAddModal();
        });
    }

    if (addEventForm) {
        addEventForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const title = document.getElementById('inputEventTitle').value;
            const day = document.getElementById('inputEventDay').value;
            const month = document.getElementById('inputEventMonth').value.toUpperCase();
            const meta = document.getElementById('inputEventMeta').value;
            const desc = document.getElementById('inputEventDesc').value;

            // Create new event item element
            const newEvent = document.createElement('div');
            newEvent.className = 'event-item event-open-modal';
            newEvent.dataset.title = title;
            newEvent.dataset.date = `${day} ${month}`;
            newEvent.dataset.time = meta;
            newEvent.dataset.desc = desc;

            newEvent.innerHTML = `
                <div class="event-date-box">
                    <span class="ev-day">${day}</span>
                    <span class="ev-month">${month}</span>
                </div>
                <div class="event-details">
                    <h4 class="event-name">${title}</h4>
                    <p class="event-meta">${meta}</p>
                    <a href="javascript:void(0)" class="read-more-link purple-link">Read More ...</a>
                </div>
            `;

            // Attach click listener for modal
            newEvent.addEventListener('click', function() {
                if (modalTitle) modalTitle.textContent = title;
                if (modalCategory) modalCategory.textContent = 'EVENT';
                if (modalDate) modalDate.textContent = `${day} ${month} • ${meta}`;
                if (modalContent) modalContent.innerHTML = `<p>${desc}</p><p><strong>Time &amp; Location:</strong> ${meta}</p>`;
                if (modalImage) modalImage.style.display = 'none';
                if (articleModal) articleModal.style.display = 'flex';
            });

            if (eventsListContainer) {
                eventsListContainer.prepend(newEvent);
            }

            closeAddModal();
        });
    }

});
</script>
