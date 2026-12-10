<div class="visimisi-container">
    
    <!-- HEADER SECTION: JUDUL VISI & MISI (MERAH), SUBTITLE SINGKAT -->
    <div class="vm-header-wrap">
        <div class="vm-tag-pill">ORGANIZATIONAL GOALS</div>
        <h2 class="vm-title">Vision &amp; <span class="nev-wipe">Mission</span></h2>
        {{-- <p class="vm-subtitle">Komitmen terarah dan peta jalan Network Evolution dalam mencetak periset digital masa depan.</p> --}}
    </div>

    <!-- 1. KARTU PRIMARY VISION (BERSIH & ELEGAN) — misi digabung di dalamnya -->
    <div class="visi-card nev-card">
        <div class="visi-card-header">
            <div class="visi-badge nev-tag">
                PRIMARY VISION
            </div>
            <span class="visi-org-name">NETWORK EVOLUTION</span>
        </div>

        <div class="visi-card-body">
            <blockquote class="visi-quote">
                &ldquo;To establish <strong class="hl-white">Network Evolution (NEV)</strong> as a <strong class="hl-red">collaborative, disciplined, and progressive</strong> research family; a place where all members grow in technical expertise (<strong class="hl-white">hard skills</strong>) and professional skills (<strong class="hl-white">soft skills</strong>), and produce scholarly work with real impact on the advancement of <strong class="hl-white">networking</strong>, <strong class="hl-white">sysadmin</strong>, and <strong class="hl-white">cybersecurity</strong>.&rdquo;
            </blockquote>
            <div class="visi-watermark" aria-hidden="true">&ldquo;</div>
        </div>

        <!-- INNER DIVIDER -->
        <div class="vm-inner-divider"></div>

        <!-- MISI HEADER (inside visi-card) -->
        <div class="misi-header-bar">
            <div class="misi-badge nev-tag">
                PRIMARY MISSION
            </div>
            <span class="misi-org-name">NETWORK EVOLUTION</span>
        </div>

        <!-- 6 MISI CARDS (inside visi-card) -->
        <div class="misi-grid">

            <!-- MISI 01 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">01</div>
                <h3 class="misi-title">Supportive Learning Ecosystem</h3>
                <p class="misi-desc">Build a supportive learning ecosystem where everyone grows together.</p>
            </div>

            <!-- MISI 02 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">02</div>
                <h3 class="misi-title">Hard Skill Development</h3>
                <p class="misi-desc">Strengthen networking, sysadmin, and cybersecurity skills through research &amp; practice.</p>
            </div>

            <!-- MISI 03 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">03</div>
                <h3 class="misi-title">Professional Soft Skills</h3>
                <p class="misi-desc">Develop professional soft skills: communication, leadership, and teamwork.</p>
            </div>

            <!-- MISI 04 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">04</div>
                <h3 class="misi-title">Research &amp; Documentation Culture</h3>
                <p class="misi-desc">Encourage a consistent culture of research, knowledge sharing, and documentation.</p>
            </div>

            <!-- MISI 05 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">05</div>
                <h3 class="misi-title">Alumni &amp; Practitioner Synergy</h3>
                <p class="misi-desc">Open up collaboration and industry insight together with alumni &amp; practitioners.</p>
            </div>

            <!-- MISI 06 -->
            <div class="misi-card nev-card">
                <div class="misi-number nev-num">06</div>
                <h3 class="misi-title">Impactful Contributions</h3>
                <p class="misi-desc">Produce impactful work and meaningful contributions.</p>
            </div>

        </div>
    </div>

</div>

<style>
/* ==========================================================
   VISI & MISI SECTION (SOLID HITAM, KONSISTEN & BERSIH)
   ========================================================== */
.visimisi-section {
    padding: 48px 0 85px;
    background: var(--nev-bg) !important;
    position: relative;
    z-index: 5;
    border-top: none;
    border-bottom: 1px solid var(--nev-line);
}

.visimisi-container {
    max-width: 1180px;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    padding-left: 16px;
    padding-right: 16px;
}

/* ==========================================================
   HEADER SECTION: JUDUL VISI & MISI (MERAH), SUBTITLE SINGKAT
   ========================================================== */
.vm-header-wrap {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 36px;
    position: relative;
}


.vm-tag-pill {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: var(--nev-ink-2);
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
}

.vm-title {
    font-size: clamp(1.65rem, 2.4vw, 2.15rem);
    font-weight: 700;
    color: var(--nev-ink) !important;
    line-height: 1.2;
    letter-spacing: -0.4px;
    margin: 0 0 12px 0;
}

.vm-subtitle {
    font-size: clamp(0.92rem, 1.2vw, 1.02rem);
    font-weight: 400;
    color: var(--nev-ink-2);
    line-height: 1.6;
    margin: 0;
}

.visi-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--nev-line);
}

.visi-org-name {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    color: var(--nev-ink-2);
    text-transform: uppercase;
}

.visi-card-body {
    padding-top: 40px;
    position: relative;
    z-index: 2;
    text-align: center;
}

.visi-quote {
    font-size: clamp(0.98rem, 1.15vw, 1.06rem);
    font-weight: 400;
    line-height: 1.8;
    color: var(--nev-ink);
    margin: 0 auto;
    max-width: 980px;
    letter-spacing: 0.1px;
    text-align: center;
}

.hl-white {
    color: var(--nev-ink);
    font-weight: 600;
}

.hl-red {
    color: var(--nev-accent-text);
    font-weight: 600;
    text-shadow: none;
}

.visi-watermark {
    position: absolute;
    left: 0;
    top: -14px;
    font-family: var(--nev-display);
    font-size: 84px;
    line-height: 1;
    color: var(--nev-accent);
    opacity: 0.1;
    pointer-events: none;
    user-select: none;
    z-index: 0;
}
.visi-quote { position: relative; z-index: 1; }

/* ==========================================================
   INNER DIVIDER (between visi & misi inside the same card)
   ========================================================== */
.vm-inner-divider {
    border: none;
    border-top: 1px solid var(--nev-line);
    margin: 28px 0 24px;
}

/* ==========================================================
   2. HEADER MISI ORGANISASI (inside visi-card)
   ========================================================== */
.misi-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding: 0 4px;
}

.misi-org-name {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    color: var(--nev-ink-2);
    text-transform: uppercase;
}

/* ==========================================================
   3. GRID 6 MISI ORGANISASI (3 KOLOM PROPORSIONAL)
   ========================================================== */
.visi-card { padding: 28px 32px; overflow: hidden; position: relative; }
.misi-card { display: flex; flex-direction: column; padding: 20px 24px; }
.misi-number { margin-bottom: 12px; }

.misi-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    width: 100%;
}

.misi-title {
    font-size: clamp(1.02rem, 1.2vw, 1.14rem);
    font-weight: 700;
    color: var(--nev-ink);
    margin: 0 0 10px 0;
    letter-spacing: -0.2px;
    line-height: 1.35;
}

.misi-desc {
    font-size: clamp(0.85rem, 1.02vw, 0.92rem);
    color: var(--nev-ink-2);
    line-height: 1.65;
    margin: 0;
    font-weight: 400;
}

/* ==========================================================
   RESPONSIVE DESIGN (TABLET & MOBILE)
   ========================================================== */
@media (max-width: 992px) {
    .misi-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }
}

@media (max-width: 640px) {
    .visimisi-container {
        padding-left: 16px;
        padding-right: 16px;
    }

    .visimisi-section {
        padding: 36px 0 60px;
    }

    .visi-card { padding: 20px 16px; }

    .visi-card-header {
        margin-bottom: 16px;
        padding-bottom: 12px;
    }

    .vm-inner-divider {
        margin: 20px 0 18px;
    }

    .visi-org-name, .misi-org-name {
        font-size: 9.5px;
        letter-spacing: 1px;
    }

    .visi-quote {
        font-size: 0.95rem;
        line-height: 1.75;
    }

    .visi-watermark {
        display: none;
    }

    .visi-card-body { padding-top: 0; }

    .misi-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .vm-header-wrap {
        margin-bottom: 24px;
    }
}
</style>
