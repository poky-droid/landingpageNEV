<!-- ==========================================================
     NEV ORGANIZATION (STRUKTUR ORGANISASI)
     Leadership & BPH: Head, Deputy Head, General Secretary, Treasurer
     Departemen / Divisi: ARD, HR, Media Creative, PR
     Breakpoint: 768px Standar NEV
     ========================================================== -->
<div class="nev-org-wrap">

    <!-- ── 1. HEADER SECTION ── -->
    <header class="org-head">
        <h1 class="org-title">Organizational <span>Structure</span></h1>
        <p class="org-sub">Leadership and Executive Board of the Network Evolution Laboratory{{ $periode ? ', Term '.$periode : '' }}.</p>
    </header>

    @php
        $singkat = fn ($j) => ['Head of Laboratory' => 'HEAD', 'Deputy Head of Laboratory' => 'DEPUTY'][$j] ?? mb_strtoupper($j);
    @endphp

    @if($spotlight->isNotEmpty())
    <!-- ── 2. FEATURED SPOTLIGHT AUTO-SLIDE (HEAD & DEPUTY HEAD OF LABORATORY) ── -->
    <div class="featured-spotlight-box nev-card" id="leaderSlider" aria-label="Leadership spotlight">
        @foreach($spotlight as $i => $p)
        @php $v = $i > 0 ? 'vice-' : ''; @endphp
        <div class="spotlight-slide {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}">

            <div class="slide-photo-side">
                <div class="slide-photo-frame">
                    @if($p->foto_url)
                        <img loading="lazy" decoding="async" src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="leader-main-img">
                    @else
                        <div class="slide-photo-ph {{ $i ? 'vice-ph' : '' }}">
                            <span class="ph-monogram">{{ $p->inisial }}</span>
                            <span class="ph-label">Official Photo</span>
                        </div>
                    @endif
                    <span class="photo-floating-pill nev-tag"><span class="pill-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span> &bull; {{ \Illuminate\Support\Str::title(mb_strtolower($singkat($p->jabatan->nama_jabatan))) }}</span>
                </div>
            </div>

            <div class="slide-info-side">
                <div class="info-top-badge {{ $i ? 'vice-badge' : '' }}">
                    <span class="spotlight-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="officer-role-kicker {{ $i ? 'vice-kicker' : '' }}">{{ mb_strtoupper($p->jabatan->nama_jabatan) }}</span>
                </div>
                <h2 class="leader-headline">{{ $p->nama }}</h2>
                @if($p->bio ?: $p->jabatan->deskripsi)
                <p class="leader-brief">{{ $p->bio ?: $p->jabatan->deskripsi }}</p>
                @endif

                @if($p->link_profil)
                <div class="profile-link-container">
                    <a href="{{ $p->link_profil }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">
                        <span>View profile</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endforeach

        @if($spotlight->count() > 1)
        <!-- SLIDER CONTROLS (NAV DOTS & BUTTONS) -->
        <div class="slider-controls-bar">
            <div class="slider-dots">
                @foreach($spotlight as $i => $p)
                <button type="button" class="dot-btn nev-btn nev-btn-secondary nev-btn-sm {{ $i === 0 ? 'active' : '' }}" data-slide-to="{{ $i }}" aria-label="Slide {{ $i + 1 }}: {{ $p->jabatan->nama_jabatan }}">
                    <span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}. {{ $singkat($p->jabatan->nama_jabatan) }}</span>
                </button>
                @endforeach
            </div>
            <div class="slider-arrows">
                <button type="button" class="arrow-nav-btn nev-btn nev-btn-secondary nev-btn-sm prev" id="btnPrevSlide" aria-label="Previous slide">&larr;</button>
                <button type="button" class="arrow-nav-btn nev-btn nev-btn-secondary nev-btn-sm next" id="btnNextSlide" aria-label="Next slide">&rarr;</button>
            </div>
        </div>
        @endif
    </div>
    @endif

    @if($officers->isNotEmpty())
    <!-- ── 3. GENERAL SECRETARY & TREASURER ── -->
    <div class="sub-officers-section">
        <div class="officers-cards-grid">
            @foreach($officers as $k => $p)
            @php $num = str_pad($spotlight->count() + $k + 1, 2, '0', STR_PAD_LEFT); @endphp
            <div class="officer-card nev-card">
                <div class="officer-card-inner">
                    <div class="officer-avatar-box">
                        @if($p->foto_url)
                        <img loading="lazy" decoding="async" src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="officer-avatar-img">
                    @else
                        <div class="officer-avatar-ph"><span>{{ $p->inisial }}</span></div>
                    @endif
                    </div>

                    <div class="officer-content">
                        <div class="officer-header-meta">
                            <span class="officer-num">{{ $num }}</span>
                            <span class="officer-role-kicker">{{ mb_strtoupper($p->jabatan->nama_jabatan) }}</span>
                        </div>
                        <h3 class="officer-name">{{ $p->nama }}</h3>

                        @if($p->link_profil)
                        <div class="profile-link-container">
                            <a href="{{ $p->link_profil }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">
                                <span>View profile</span>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif


    <!-- ── 4. DIVISI ORGANISASI ── -->
    <div class="departments-section">
        <div class="dept-header-row">
            <span class="dept-main-kicker">DEPARTMENTS</span>
        </div>

        <div class="dept-list-wrap">
            @foreach($departemen as $index => $div)
                @php $num = str_pad($spotlight->count() + $officers->count() + 1 + $index, 2, '0', STR_PAD_LEFT); @endphp
                <div class="dept-row-item nev-card {{ $index === 0 ? 'active' : '' }}" data-dept="{{ $index }}">
                    <div class="dept-row-header">
                        <span class="dept-num">{{ $num }}</span>
                        <h3 class="dept-title">{{ $div->nama }}</h3>
                        <span class="dept-toggle-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>
                        </span>
                    </div>
                    <div class="dept-collapse-body">
                        <p class="dept-description">{{ $div->deskripsi }}</p>

                        <div class="dept-team-wrapper">
                            <div class="team-photo-grid">
                                @foreach($div->anggota as $m)
                                @if($m->jabatan?->urutan === \App\Models\Jabatan::URUTAN_KOORDINATOR)
                                <div class="team-photo-card nev-card is-koor">
                                    <div class="card-photo-frame">
                                        @if($m->foto_url)
                                            <img loading="lazy" decoding="async" src="{{ $m->foto_url }}" alt="{{ $m->nama }}" class="card-photo-img">
                                        @else
                                            <div class="card-photo-ph koor-ph">
                                                <span class="ph-monogram-text">{{ $m->inisial }}</span>
                                                <span class="ph-slot-label">Official Photo</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-photo-info">
                                        <h4 class="card-person-name">{{ $m->nama }}</h4>
                                        <span class="card-person-role koor-role">Head of {{ $div->nama }}</span>
                                        @if($m->link_profil)
                                        <div class="card-profile-link-container">
                                            <a href="{{ $m->link_profil }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">
                                                <span>View profile</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <div class="team-photo-card nev-card is-staff">
                                    <div class="card-photo-frame">
                                        @if($m->foto_url)
                                            <img loading="lazy" decoding="async" src="{{ $m->foto_url }}" alt="{{ $m->nama }}" class="card-photo-img">
                                        @else
                                            <div class="card-photo-ph ">
                                                <span class="ph-monogram-text">{{ $m->inisial }}</span>
                                                <span class="ph-slot-label">Official Photo</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-photo-info">
                                        <h4 class="card-person-name">{{ $m->nama }}</h4>
                                        <span class="card-person-role ">{{ $m->jabatan?->nama_jabatan ?? 'Staff' }}</span>
                                        @if($m->link_profil)
                                        <div class="card-profile-link-container">
                                            <a href="{{ $m->link_profil }}" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-secondary nev-btn-sm">
                                                <span>View profile</span>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>


<!-- ==========================================
     CSS STYLING (CONSISTENT PADDING & VISUAL HARMONY)
     ========================================== -->
<style>
* {
    box-sizing: border-box;
}

.nev-org-wrap {
    width: 100%;
    max-width: 860px;
    margin: 0 auto;
    padding: 0;
    color: var(--nev-ink);
    font-family: var(--nev-font);
}

/* 1. HEADER */
.org-head {
    text-align: center;
    margin-bottom: 32px;
}

.org-title {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 800;
    letter-spacing: -1px;
    color: var(--nev-ink);
    margin: 0 0 10px;
    line-height: 1.15;
}

.org-title span {
    color: var(--nev-accent);
    text-shadow: none;
}

.org-sub {
    font-size: clamp(13px, 2vw, 14px);
    color: var(--nev-ink-2);
    margin: 0 auto;
    max-width: 540px;
    line-height: 1.6;
}


/* 2. FEATURED SPOTLIGHT AUTO-SLIDER */
.featured-spotlight-box {
    position: relative;
    -webkit-
    padding: 28px;
    margin-bottom: 28px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.spotlight-slide {
    display: none;
    grid-template-columns: 240px 1fr;
    gap: 28px;
    align-items: center;
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.4s ease, transform 0.4s ease;
}

.spotlight-slide.active {
    display: grid;
    opacity: 1;
    transform: translateY(0);
}

/* SLIDE PHOTO SIDE */
.slide-photo-side {
    width: 100%;
}

.slide-photo-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1.22;
    background: var(--nev-surface);
    border: 1px solid var(--nev-line);
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgb(var(--nev-shadow-rgb) / 0.09);
}

.leader-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.slide-photo-ph {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(180deg, var(--nev-surface) 0%, var(--nev-bg) 100%);
}

.slide-photo-ph.vice-ph {
    background: linear-gradient(180deg, var(--nev-surface) 0%, var(--nev-bg) 100%);
}

.ph-monogram {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: 2px;
}

.ph-label {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 9.5px;
    color: var(--nev-muted);
    letter-spacing: 1px;
}

/* SLIDE INFO SIDE */
.slide-info-side {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.info-top-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.arrow-nav-btn { width: 32px; padding: 0; }
.photo-floating-pill { position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); }

.spotlight-num {
    font-family: var(--nev-font);
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    color: var(--nev-muted);
    letter-spacing: 0;
    min-width: 24px;
}



.officer-role-kicker.vice-kicker {
    color: var(--nev-muted);
}

.leader-headline {
    font-size: clamp(1.6rem, 3.8vw, 2.2rem);
    font-weight: 800;
    letter-spacing: -0.6px;
    color: var(--nev-ink);
    margin: 0 0 8px;
    line-height: 1.15;
}

.leader-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    color: var(--nev-muted);
    margin-bottom: 14px;
}

.leader-brief {
    font-size: clamp(12.5px, 1.8vw, 13.5px);
    color: var(--nev-ink-2);
    line-height: 1.7;
    margin: 0 0 18px;
    max-width: 480px;
}

/* SLIDER CONTROLS BAR */
.slider-controls-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid var(--nev-line);
}

.slider-dots {
    display: flex;
    align-items: center;
    gap: 8px;
}

.slider-arrows {
    display: flex;
    gap: 8px;
}


/* 3. SEKRETARIAT & KEUANGAN (TWO CONSISTENT CARDS) */
.sub-officers-section {
    width: 100%;
}

.officers-cards-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.officer-card {
    position: relative;
    overflow: hidden;
    -webkit-
    padding: 24px;
    transition: transform 0.25s ease,
                border-color 0.25s ease,
                box-shadow 0.25s ease;
}

.officer-card-inner {
    position: relative;
    z-index: 1;
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.officer-avatar-box {
    width: 78px;
    height: 92px;
    border-radius: 10px;
    background: var(--nev-surface);
    border: 1px solid var(--nev-line);
    overflow: hidden;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.officer-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.officer-avatar-ph {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, var(--nev-surface) 0%, var(--nev-bg) 100%);
    font-family: 'IBM Plex Mono', monospace;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: 1px;
}

.officer-content {
    flex: 1;
}

.officer-header-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}

.officer-num {
    font-family: var(--nev-font);
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    color: var(--nev-muted);
    letter-spacing: 0;
    min-width: 24px;}

.officer-role-kicker {
    display: inline-block;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: var(--nev-ink-2);
    text-transform: uppercase;
    transition: color 0.2s ease;
}

.officer-card:hover .officer-role-kicker {
    color: var(--nev-accent-text);
}

.officer-name {
    font-size: clamp(1.15rem, 2.5vw, 1.35rem);
    font-weight: 700;
    letter-spacing: -0.3px;
    color: var(--nev-ink);
    margin: 0 0 4px;
    line-height: 1.25;
}

.officer-dept {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    color: var(--nev-ink-2);
    margin: 0 0 14px;
}


/* 4. BIDANG & DEPARTEMEN SECTION (SESUAI GAMBAR REFERENSI USER) */
.departments-section {
    width: 100%;
    margin-top: 36px;
}

.dept-header-row {
    margin-bottom: 16px;
    padding-left: 2px;
}

.dept-main-kicker {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2.5px;
    color: var(--nev-ink-2);
    text-transform: uppercase;
}

.dept-list-wrap {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

/* ZERO-JITTER, LUXURY CALM ROW ITEM */
.dept-row-item {
    position: relative;
    -webkit-
    padding: 20px 24px;
    cursor: pointer;
    overflow: hidden;
    transition: background-color 0.25s ease,
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                transform 0.25s ease;
}

.dept-row-item.active { border-color: var(--nev-line-strong); }

.dept-row-item.active:hover {
    background: rgb(var(--nev-ink-rgb) / 0.114);
    border-color: var(--nev-line-strong);
}

.dept-row-item:hover .dept-bg-num {
    color: var(--nev-muted);
}

.dept-row-item.active .dept-bg-num {
    color: var(--nev-muted);
}

.dept-row-header {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 18px;
}

.dept-num {
    font-family: var(--nev-font);
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    color: var(--nev-muted);
    letter-spacing: 0;
    min-width: 28px;
    letter-spacing: 0.5px;
    transition: color 0.2s ease;
}

.dept-row-item:hover .dept-num,
.dept-row-item.active .dept-num {
    color: var(--nev-accent-text);
}

.dept-title {
    font-size: clamp(1.15rem, 3vw, 1.35rem);
    font-weight: 800;
    color: var(--nev-ink);
    margin: 0;
    flex: 1;
    letter-spacing: -0.4px;
    transition: color 0.2s ease;
}

.dept-row-item:hover .dept-title,
.dept-row-item.active .dept-title {
    color: var(--nev-ink);
}

.dept-toggle-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    color: var(--nev-muted);
    background: var(--nev-surface);
    border: 1px solid var(--nev-line);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                color 0.2s ease,
                background-color 0.2s ease,
                border-color 0.2s ease;
}

.dept-row-item:hover .dept-toggle-icon {
    color: var(--nev-ink);
    transform: translateX(3px);
    background: var(--nev-surface-2);
    border-color: var(--nev-line);
}

.dept-row-item.active .dept-toggle-icon {
    transform: rotate(90deg);
    color: var(--nev-accent-text);
    background: var(--nev-surface-2);
    border-color: var(--nev-line-strong);
}

.dept-row-item.active:hover .dept-toggle-icon {
    transform: rotate(90deg);
    background: var(--nev-surface-2);
    border-color: var(--nev-line-strong);
}

.dept-collapse-body {
    position: relative;
    z-index: 1;
    display: none;
    padding-top: 18px;
    padding-left: 46px;
    margin-top: 16px;
    border-top: 1px solid var(--nev-line);
    animation: deptFadeIn 0.32s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.dept-row-item.active .dept-collapse-body {
    display: block;
}

@keyframes deptFadeIn {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dept-description {
    font-size: 13px;
    color: var(--nev-ink-2);
    line-height: 1.65;
    margin: 0 0 12px;
    max-width: 620px;
}

/* ── DEPT TEAM / ROSTER STYLING ── */
.dept-team-wrapper {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin: 16px 0 4px;
}

.team-photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(136px, 1fr));
    gap: 12px;
}

.team-photo-card {
    display: flex;
    flex-direction: column;
    padding: 8px;
    overflow: hidden;
    transition: transform 0.25s ease,
                border-color 0.25s ease,
                box-shadow 0.25s ease;
}



.team-photo-card.is-koor:hover {
    border-color: var(--nev-line-strong);
    box-shadow: 0 10px 26px rgb(var(--nev-shadow-rgb) / 0.108);
}

.card-photo-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1.18;
    background: var(--nev-bg);
    border: 1px solid var(--nev-line);
    border-radius: 9px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-photo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.card-photo-ph {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    background: linear-gradient(180deg, var(--nev-surface) 0%, var(--nev-bg) 100%);
}

.card-photo-ph.koor-ph {
    background: linear-gradient(180deg, var(--nev-surface) 0%, var(--nev-bg) 100%);
}

.ph-monogram-text {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: 1px;
}

.koor-ph .ph-monogram-text {
    color: var(--nev-accent-text);
}

.ph-slot-label {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 9px;
    color: var(--nev-muted);
    letter-spacing: 1px;
}

.card-photo-info {
    padding: 10px 4px 4px;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.card-person-name {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--nev-ink);
    line-height: 1.35;
    margin: 0;
}

.card-person-role {
    font-size: 11px;
    color: var(--nev-muted);}

.card-person-role.koor-role { color: var(--nev-ink-2); font-weight: 600; }


/* 5. LIHAT PROFIL LINK (CLEAN & MINIMALIST) */
.profile-link-container {
    display: inline-flex;
}

.card-profile-link-container {
    display: inline-flex;
    margin-top: 5px;
}


/* ==========================================
     RESPONSIVE BREAKPOINTS (STANDAR 768px & 480px)
     ========================================== */
@media (max-width: 768px) {
    .org-head {
        margin-bottom: 24px;
    }

    .featured-spotlight-box {
        padding: 20px;
        margin-bottom: 24px;
    }

    .spotlight-slide {
        grid-template-columns: 1fr;
        gap: 20px;
        text-align: center;
    }

    .slide-photo-side {
        max-width: 200px;
        margin: 0 auto;
    }

    .info-top-badge {
        justify-content: center;
    }

    .leader-meta-chip {
        justify-content: center;
    }

    .leader-brief {
        margin: 0 auto 16px;
    }

    .profile-link-container {
        justify-content: center;
    }

    .slider-controls-bar {
        margin-top: 18px;
        padding-top: 14px;
    }

    .officers-cards-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .officer-card {
        padding: 20px;
    }

    .officer-card-inner {
        gap: 16px;
    }

    .dept-collapse-body {
        padding-left: 0;
    }

    .team-photo-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .dept-row-item {
        padding: 16px 14px;
    }
}

@media (max-width: 480px) {

    .featured-spotlight-box {
        padding: 16px;
    }

    .slide-photo-side {
        max-width: 170px;
    }

    .officer-card {
        padding: 16px;
    }

    .officer-avatar-box {
        width: 60px;
        height: 60px;
        border-radius: 10px;
    }

    .officer-card-inner {
        gap: 14px;
    }

    .dept-row-header {
        gap: 12px;
    }

    .dept-num {
        min-width: 24px;
        font-size: 13px;
    }

    .dept-title {
        font-size: 1.1rem;
    }
}
</style>


<!-- ==========================================
     JAVASCRIPT: AUTO-SLIDER & DEPT ACCORDION
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ── 1. SPOTLIGHT AUTO-SLIDER ── */
    const slides = document.querySelectorAll('.spotlight-slide');
    const dots = document.querySelectorAll('.dot-btn');
    const btnPrev = document.getElementById('btnPrevSlide');
    const btnNext = document.getElementById('btnNextSlide');
    const sliderContainer = document.getElementById('leaderSlider');

    if (slides.length) {
        let currentIndex = 0;
        let autoSlideTimer = null;
        const intervalTime = 5500;

        function showSlide(index) {
            if (index < 0) index = slides.length - 1;
            if (index >= slides.length) index = 0;

            currentIndex = index;

            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === currentIndex);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        function nextSlide() {
            showSlide(currentIndex + 1);
        }

        function prevSlide() {
            showSlide(currentIndex - 1);
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlideTimer = setInterval(nextSlide, intervalTime);
        }

        function stopAutoSlide() {
            if (autoSlideTimer) {
                clearInterval(autoSlideTimer);
                autoSlideTimer = null;
            }
        }

        if (btnNext) {
            btnNext.addEventListener('click', () => {
                nextSlide();
                startAutoSlide();
            });
        }

        if (btnPrev) {
            btnPrev.addEventListener('click', () => {
                prevSlide();
                startAutoSlide();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                const slideTo = parseInt(this.getAttribute('data-slide-to'), 10);
                showSlide(slideTo);
                startAutoSlide();
            });
        });

        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }

        showSlide(0);
        startAutoSlide();
    }

    /* ── 2. DEPT COLLAPSE ACCORDION ── */
    const deptItems = document.querySelectorAll('.dept-row-item');
    deptItems.forEach((item) => {
        const header = item.querySelector('.dept-row-header');
        if (header) {
            header.addEventListener('click', function (e) {
                e.stopPropagation();
                const isCurrentlyActive = item.classList.contains('active');
                
                // Tutup item lain jika ingin model single accordion
                deptItems.forEach(d => d.classList.remove('active'));

                // Toggle item saat ini
                if (!isCurrentlyActive) {
                    item.classList.add('active');
                }
            });
        }
    });
});
</script>
