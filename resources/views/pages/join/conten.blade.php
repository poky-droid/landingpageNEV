<!-- ==========================================================
     NEV OPEN RECRUITMENT PAGE (LET'S JOIN)
     Sleek, Clean, Consistent with Modules & Publications
     Standard Breakpoint: 768px & 480px
     ========================================================== -->
<div class="nev-join-wrap">

    <!-- ── HEADER ── -->
    <header class="join-header">
        <div class="nev-tag join-badge">Open recruitment 2026</div>
        <h1 class="join-title">Open Recruitment <span>NEV</span></h1>
        <p class="join-subtitle">
            Registration window for new Network Evolution Laboratory members: 
            <strong>October 26 – November 6, 2026</strong>.
        </p>
    </header>


    <!-- ── COUNTDOWN TIMER ── -->
    <section class="join-countdown-box nev-card" aria-label="Registration countdown">
        <div class="countdown-topbar">
            <div class="cd-status">
                <span class="cd-status-indicator"></span>
                <span id="countdownStatus">REGISTRATION IS OPEN</span>
            </div>
            <div class="cd-deadline">
                <span>Deadline: <strong>November 6, 2026</strong></span>
            </div>
        </div>

        <!-- 4-COLUMN RESPONSIVE TIMER GRID -->
        <div class="cd-timer-grid">
            <div class="cd-item">
                <span class="cd-val" id="cd-days">00</span>
                <span class="cd-unit">DAYS</span>
            </div>
            <div class="cd-item">
                <span class="cd-val" id="cd-hours">00</span>
                <span class="cd-unit">HOURS</span>
            </div>
            <div class="cd-item">
                <span class="cd-val" id="cd-minutes">00</span>
                <span class="cd-unit">MINUTES</span>
            </div>
            <div class="cd-item cd-sec">
                <span class="cd-val" id="cd-seconds">00</span>
                <span class="cd-unit">SECONDS</span>
            </div>
        </div>

        <div class="cd-action-wrap">
            <a href="https://forms.google.com" target="_blank" rel="noopener noreferrer" class="nev-btn nev-btn-accent">Register now</a>
        </div>
    </section>


    <!-- ── POSTER & TIMELINE GRID ── -->
    <section class="join-content-grid" aria-label="Poster and registration flow">
        
        <!-- POSTER SLOT -->
        <div class="join-card nev-card join-poster-card">
            <div class="card-label">RECRUITMENT POSTER</div>
            <div class="poster-display-box" id="posterTrigger">
                @if(file_exists(public_path('images/oprec/poster.jpg')))
                    <img src="{{ asset('images/oprec/poster.jpg') }}" alt="Poster Open Recruitment NEV" class="poster-image" loading="lazy">
                @else
                    <div class="poster-placeholder">
                        <img src="{{ asset('images/brand/nev-mark.png') }}" alt="Logo NEV" class="ph-logo logo-light" width="46" height="32" loading="lazy"><img src="{{ asset('images/brand/nev-mark-dark.png') }}" alt="" class="ph-logo logo-dark" width="46" height="32" loading="lazy">
                        <span class="ph-kicker">NETWORK EVOLUTION</span>
                        <h3 class="ph-heading">OPEN RECRUITMENT <span>2026</span></h3>
                        <p class="ph-dates nev-tag">OCT 26 &ndash; NOV 6, 2026</p>
                        <span class="ph-tag nev-tag">Official Poster Coming Soon</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- SELECTION PROCESS (SESUAI DARI GAMBAR USER) -->
        <div class="join-card nev-card join-timeline-card">
            <div class="card-label">SELECTION PROCESS</div>
            <h2 class="timeline-title">Registration Stages</h2>

            <!-- TIMELINE BANNER GAMBAR ASLI -->
            <div class="timeline-banner-box">
                <img src="{{ asset('images/oprec/timeline-banner.png') }}" alt="Timeline Seleksi Oprec NEV" class="banner-img" loading="lazy">
            </div>

            <!-- TIMELINE LIST 4 TAHAP -->
            <ol class="timeline-simple-list">
                <li class="t-item active">
                    <div class="t-bullet">1</div>
                    <div class="t-text">
                        <div class="t-step-name">Registration</div>
                        <div class="t-step-date">October 26 &ndash; November 6, 2026</div>
                    </div>
                </li>
                <li class="t-item">
                    <div class="t-bullet">2</div>
                    <div class="t-text">
                        <div class="t-step-name">Presentation Selection</div>
                        <div class="t-step-date">November 9, 12, and 16, 2026</div>
                    </div>
                </li>
                <li class="t-item">
                    <div class="t-bullet">3</div>
                    <div class="t-text">
                        <div class="t-step-name">Interview</div>
                        <div class="t-step-date">November 19, 2026</div>
                    </div>
                </li>
                <li class="t-item">
                    <div class="t-bullet">4</div>
                    <div class="t-text">
                        <div class="t-step-name">Results Announcement</div>
                        <div class="t-step-date">November 27, 2026</div>
                    </div>
                </li>
            </ol>
        </div>

    </section>

</div>


<!-- ==========================================
     CSS STYLING (KONSISTEN, CLEAN, RESPONSIVE)
     ========================================== -->
<style>
* {
    box-sizing: border-box;
}

.nev-join-wrap {
    width: 100%;
    max-width: 960px;
    margin: 0 auto;
    padding: 0 0 40px 0;
    color: var(--nev-ink);
    font-family: var(--nev-font);
}

/* 1. HEADER */
.join-header {
    text-align: center;
    margin-bottom: clamp(24px, 4vw, 36px);
}

.join-title {
    font-size: clamp(1.8rem, 7vw, 3.2rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -1px;
    color: var(--nev-ink);
    margin: 0 0 12px 0;
}

.join-title span {
    color: var(--nev-accent);
}

.join-subtitle {
    font-size: clamp(12px, 2.2vw, 14px);
    color: var(--nev-ink-2);
    max-width: min(520px, 90vw);
    margin: 0 auto;
    line-height: 1.7;
}

.join-subtitle strong {
    color: var(--nev-ink);
}


/* 2. COUNTDOWN BOX */
.join-countdown-box {
    padding: clamp(20px, 4vw, 30px);
    margin-bottom: clamp(24px, 4vw, 36px);
}

.countdown-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--nev-line);
}

.cd-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'IBM Plex Mono', monospace;
    font-size: clamp(10px, 1.8vw, 11px);
    font-weight: 700;
    letter-spacing: 1px;
    color: var(--nev-ink);
}

.cd-status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #00FF66;
    box-shadow: 0 0 8px rgb(var(--nev-shadow-rgb) / 0.06);
}

.cd-deadline {
    font-family: 'IBM Plex Mono', monospace;
    font-size: clamp(10px, 1.8vw, 11px);
    color: var(--nev-muted);
}

.cd-deadline strong {
    color: var(--nev-accent-text);
}

/* 4-COLUMN TIMER GRID (RESPONSIVE) */
.cd-timer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: clamp(8px, 2vw, 14px);
    margin-bottom: 24px;
}

.cd-item {
    background: var(--nev-surface);
    border: 1px solid var(--nev-line);
    border-radius: 12px;
    padding: clamp(12px, 2.5vw, 18px) 6px;
    text-align: center;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.cd-item:hover {
    border-color: var(--nev-line-strong);
}

.cd-val {
    display: block;
    font-family: 'IBM Plex Mono', monospace;
    font-size: clamp(1.4rem, 5vw, 2.6rem);
    font-weight: 800;
    line-height: 1;
    color: var(--nev-ink);
    margin-bottom: 6px;
}

.cd-unit {
    display: block;
    font-family: 'IBM Plex Mono', monospace;
    font-size: clamp(9px, 1.8vw, 11px);
    font-weight: 700;
    letter-spacing: 1.5px;
    color: var(--nev-muted);
}

.cd-item.cd-sec .cd-val {
    color: var(--nev-accent);
    text-shadow: none;
}

/* CTA BUTTON */
.cd-action-wrap {
    text-align: center;
}


/* 3. POSTER & TIMELINE GRID */
.join-content-grid {
    display: grid;
    grid-template-columns: 330px 1fr;
    gap: 22px;
    align-items: start;
}

.join-card {
    padding: clamp(18px, 3.5vw, 24px);
}

.card-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nev-muted);
    letter-spacing: 0.04em;
    margin-bottom: 12px;
}

/* POSTER CARD */
.poster-display-box {
    border-radius: 10px;
    overflow: hidden;
    background: var(--nev-bg);
    border: 1px solid var(--nev-line);
    aspect-ratio: 3/4.2;
    display: flex;
    align-items: center;
    justify-content: center;
}

.poster-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.poster-placeholder {
    padding: 20px 14px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    width: 100%;
    box-sizing: border-box;
}

.ph-logo {
    margin-bottom: 10px;
}

.ph-kicker {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 9px;
    letter-spacing: 2px;
    color: var(--nev-muted);
    margin-bottom: 8px;
}

.ph-heading {
    font-size: clamp(1.1rem, 3vw, 1.35rem);
    font-weight: 800;
    color: var(--nev-ink);
    line-height: 1.15;
    margin: 0 0 6px 0;
}

.ph-heading span {
    color: var(--nev-accent);
}


/* TIMELINE CARD */
.timeline-title {
    font-size: clamp(1.15rem, 3vw, 1.35rem);
    font-weight: 700;
    color: var(--nev-ink);
    margin: 0 0 16px 0;
}

.timeline-banner-box {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid var(--nev-line);
    background: var(--nev-bg);
    margin-bottom: 18px;
}

.banner-img {
    width: 100%;
    height: auto;
    display: block;
}

/* LIST TAHAPAN */
.timeline-simple-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.t-item {
    display: flex;
    align-items: center;
    gap: 14px;
    background: transparent;
    border: 1px solid var(--nev-line);
    border-radius: 10px;
    padding: 12px 14px;
    transition: border-color 0.2s ease;
}

.t-item.active {
    border-color: var(--nev-line-strong);
    background: var(--nev-surface-2);
}

.t-bullet {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--nev-surface);
    font-family: 'IBM Plex Mono', monospace;
    font-weight: 700;
    font-size: 12px;
    color: var(--nev-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.t-item.active .t-bullet {
    background: var(--nev-accent);
    color: var(--nev-ink);
    box-shadow: none;
}

.t-text {
    flex-grow: 1;
}

.t-step-name {
    font-size: clamp(13px, 2vw, 14px);
    font-weight: 700;
    color: var(--nev-ink);
    margin-bottom: 2px;
}

.t-step-date {
    font-family: 'IBM Plex Mono', monospace;
    font-size: clamp(11px, 1.8vw, 12px);
    color: var(--nev-accent-text);
}


/* ==========================================
     RESPONSIVE BREAKPOINTS (768px & 480px STANDAR)
     ========================================== */
@media (max-width: 768px) {
    .join-content-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .join-poster-card {
        max-width: 420px;
        margin: 0 auto;
        width: 100%;
    }


    .countdown-topbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
}

@media (max-width: 480px) {
    .cd-timer-grid {
        gap: 6px;
    }

    .cd-item {
        padding: 10px 4px;
        border-radius: 8px;
    }

    .t-item {
        padding: 10px 12px;
        gap: 10px;
    }
}
</style>


<!-- ==========================================
     COUNTDOWN SCRIPT (REAL-TIME)
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startDate = new Date('2026-10-26T00:00:00+07:00').getTime();
    const endDate   = new Date('2026-11-06T23:59:59+07:00').getTime();

    const elDays    = document.getElementById('cd-days');
    const elHours   = document.getElementById('cd-hours');
    const elMinutes = document.getElementById('cd-minutes');
    const elSeconds = document.getElementById('cd-seconds');
    const elStatus  = document.getElementById('countdownStatus');

    function update() {
        const now = new Date().getTime();
        let target = endDate;

        if (now < startDate) {
            target = startDate;
            if (elStatus) elStatus.textContent = 'REGISTRATION OPENS IN:';
        } else if (now <= endDate) {
            target = endDate;
            if (elStatus) elStatus.textContent = 'REGISTRATION IS OPEN';
        } else {
            if (elDays) elDays.textContent = '00';
            if (elHours) elHours.textContent = '00';
            if (elMinutes) elMinutes.textContent = '00';
            if (elSeconds) elSeconds.textContent = '00';
            if (elStatus) elStatus.textContent = 'REGISTRATION CLOSED';
            return;
        }

        const diff = target - now;
        if (diff > 0) {
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);

            if (elDays) elDays.textContent = String(d).padStart(2, '0');
            if (elHours) elHours.textContent = String(h).padStart(2, '0');
            if (elMinutes) elMinutes.textContent = String(m).padStart(2, '0');
            if (elSeconds) elSeconds.textContent = String(s).padStart(2, '0');
        }
    }

    update();
    setInterval(update, 1000);
});
</script>
