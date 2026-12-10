@extends('pages.layout.master')

@section('title', 'About')

@section('content')
<section class="about-section">

  <!-- ── HERO ── -->
  <div class="hero-wrap">
    <div class="hero-bg">
      <div class="grid-lines"></div>
      <div class="glow-orb orb1"></div>
      <div class="glow-orb orb2"></div>
      <svg class="orn-quarter" viewBox="0 0 100 100" aria-hidden="true"><path d="M0 0H100A100 100 0 0 1 0 100Z" fill="#FF3131"/></svg>
      <svg class="orn-globe" viewBox="0 0 200 200" aria-hidden="true" fill="none" stroke-width="1">
        <defs><linearGradient id="ornG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0A0B0D"/><stop offset="1" stop-color="#FF3131"/></linearGradient></defs>
        <g stroke="url(#ornG)"><circle cx="100" cy="100" r="90"/><ellipse cx="100" cy="100" rx="90" ry="35"/><ellipse cx="100" cy="100" rx="35" ry="90"/><ellipse cx="100" cy="100" rx="62" ry="90"/><path d="M10 100H190M100 10V190"/></g>
      </svg>
    </div>
    <div class="nev-tag fade-in about-kicker">Network Evolution</div>
    <h1 class="hero-title fade-up">
      <span class="dim">We build the</span><br>
      <span class="red">future</span> <span class="white">of networks</span>
    </h1>
    <p class="hero-sub fade-up">A student research laboratory at Telkom University Purwokerto focused on networking, cybersecurity, and system administration.</p>
    <div class="hero-cta fade-up">
      <a href="/#divisions" class="nev-btn nev-btn-primary">Explore divisions</a>
    </div>
  </div>

  <!-- ── STATS STRIP ── -->
  <div class="stats-strip reveal" id="about-content">
    <div class="stat-item">
      <div class="stat-num" data-target="3">3</div>
      <div class="stat-lbl">Active Divisions</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="100">100%</div>
      <div class="stat-lbl">Collaboration %</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">∞</div>
      <div class="stat-lbl">Innovation</div>
    </div>
  </div>

  <!-- ── ABOUT PROSE ── -->
  <div class="inner-section">
    <div class="section-label reveal">Who We Are</div>
    <div class="prose-grid">
      <div class="prose-card reveal left">
        <p>NETWORK EVOLUTION is dedicated to exploring the latest advancements in networking, cybersecurity, and digital infrastructure.</p>
      </div>
      <div class="prose-card reveal">
        <p>We run bootcamps, knowledge-sharing sessions, and research projects so members gain hands-on infrastructure experience.</p>
      </div>
    </div>
  </div>

  <!-- ── VISION MISSION ── -->
  <div class="inner-section">
    <div class="section-label reveal">Core Principles</div>
    <h2 class="section-title reveal">Vision & Mission</h2>
    <div class="vm-grid vm-grid-single">
      <div class="vm-card nev-card vision reveal left">
        <div class="vm-number nev-num">01</div>
        <span class="vm-tag">Vision</span>
        <h2>Our Vision</h2>
        <p>To establish NEV as a collaborative, disciplined, and progressive research group. A place where all members grow in technical expertise and professional skills, while producing scientific work that has a tangible impact on the advancement of networking, system administration, and cybersecurity.</p>

        <div class="vm-divider"></div>

        <div class="vm-number nev-num" style="margin-top: 8px;">02</div>
        <span class="vm-tag">Mission</span>
        <h2>Our Mission</h2>
        <ul class="vm-list">
          <li><span class="vm-bullet"></span>Guide new members through structured modules and hands-on practice.</li>
          <li><span class="vm-bullet"></span>Strengthen networking, system administration, and cybersecurity skills through research.</li>
          <li><span class="vm-bullet"></span>Develop professional soft skills: communication, leadership, and teamwork.</li>
          <li><span class="vm-bullet"></span>Encourage a consistent culture of research, knowledge sharing, and documentation.</li>
          <li><span class="vm-bullet"></span>Foster collaboration with alumni and industry practitioners.</li>
          <li><span class="vm-bullet"></span>Produce impactful works and meaningful contributions.</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- ── CORE VALUES ── -->
  <div class="inner-section" style="padding-bottom: 100px">
    <div class="section-label reveal">What Drives Us</div>
    <h2 class="section-title reveal">Core Values</h2>
    <div class="values-grid reveal">
      <div class="value-item">
        <div class="value-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
        <h3>Research First</h3>
        <p>Research as the foundation of every decision and innovation.</p>
      </div>
      <div class="value-item">
        <div class="value-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Collaborative</h3>
        <p>Growing together is stronger than moving forward alone.</p>
      </div>
      <div class="value-item">
        <div class="value-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <h3>Progressive</h3>
        <p>Always moving forward, adaptable to technological changes.</p>
      </div>
      <div class="value-item">
        <div class="value-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3>Integrity</h3>
        <p>Disciplined, honest, and responsible in every work.</p>
      </div>
    </div>
  </div>

</section>
@include('pages.footer.conten')
@endsection

@push('styles')
<style>

*, *::before, *::after { box-sizing: border-box; }

.about-section {
    background: var(--nev-bg);
    font-family: var(--nev-font);
    color: var(--nev-ink);
    overflow: hidden;
}
body {
    margin: 0;
    padding: 0;
    background: var(--nev-bg);
    min-height: 100%;
    overflow-x: hidden;
}

/* ── HERO ── */
.hero-wrap {
    position: relative;
    min-height: 100vh;
    min-height: 100svh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 100px 24px 60px;
    overflow: hidden;
}

.hero-bg { position: absolute; inset: 0; pointer-events: none; }
.orn-quarter { position: absolute; left: 0; top: 0; width: clamp(90px, 14vw, 180px); height: auto; }
.orn-globe { position: absolute; right: 4%; bottom: 6%; width: clamp(110px, 16vw, 220px); height: auto; opacity: .35; }
[data-theme="dark"] .orn-globe { opacity: .5; }
@media (max-width: 560px) { .orn-globe { display: none; } .orn-quarter { width: 52px; } }


.grid-lines {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255, 49, 49, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 49, 49, 0.04) 1px, transparent 1px);
    background-size: 60px 60px;
}

.glow-orb { position: absolute; border-radius: 50%; filter: blur(80px); }
.orb1 {
    width: 500px; height: 500px;
    background: var(--nev-accent); opacity: 0.12;
    top: -150px; left: 50%; transform: translateX(-50%);
}
.orb2 {
    width: 250px; height: 250px;
    background: var(--nev-accent); opacity: 0.06;
    bottom: 0; right: 8%;
}
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

.hero-title {
    font-size: clamp(2rem, 8vw, 4.2rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -1px;
    margin-bottom: 20px;
    position: relative; z-index: 1;
}
.hero-title .white { color: var(--nev-ink); }
.hero-title .red   { color: var(--nev-accent); }
.hero-title .dim   { color: var(--nev-muted); }

.hero-sub {
    max-width: 460px;
    color: var(--nev-muted);
    font-size: clamp(0.85rem, 3vw, 1rem);
    line-height: 1.75;
    font-weight: 300;
    margin-bottom: 36px;
    position: relative; z-index: 1;
}

.hero-cta {
    display: flex; gap: 12px;
    flex-wrap: wrap; justify-content: center;
    position: relative; z-index: 1;
}

.btn-outline {
    background: transparent; color: var(--nev-ink);
    border: 1px solid var(--nev-line);
    padding: 13px 30px; border-radius: 8px;
    font-size: 0.88rem; font-weight: 500;
    text-decoration: none; transition: all 0.2s; display: inline-block;
}
.btn-outline:hover { border-color: var(--nev-line-strong); color: var(--nev-accent-text); }

/* ── STATS STRIP ── */
.stats-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    border-top: 1px solid var(--nev-line);
    border-bottom: 1px solid var(--nev-line);
}
.stat-item {
    padding: 32px 20px; text-align: center;
    border-right: 1px solid var(--nev-line);
}
.stat-item:last-child { border-right: none; }
.stat-num {
    font-size: 2.2rem; font-weight: 800;
    color: var(--nev-accent); letter-spacing: -1px;
}
.stat-lbl {
    font-size: 0.68rem; color: var(--nev-ink-2);
    letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px;
}

/* ── INNER SECTIONS ── */
.inner-section { max-width: 960px; margin: 0 auto; padding: 80px 24px 0; }

.section-label {
    display: flex; align-items: center; gap: 10px;
    font-size: 11px; letter-spacing: 2.5px; text-transform: uppercase;
    color: var(--nev-accent-text); margin-bottom: 16px;
}
.section-label::before { content:''; width: 24px; height: 1px; background: var(--nev-accent); }

.section-title {
    font-size: clamp(1.4rem, 3.5vw, 2.2rem);
    font-weight: 700; color: var(--nev-ink);
    letter-spacing: -0.5px; margin-bottom: 0; line-height: 1.25;
}

/* ── PROSE CARDS ── */
.prose-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px; margin-top: 32px;
}
.prose-card {
    background: transparent;
    border: 1px solid var(--nev-line);
    border-radius: 12px; padding: 24px;
    transition: border-color 0.3s;
}
.prose-card:hover { border-color: var(--nev-line-strong); }
.prose-card p { color: var(--nev-muted); font-size: 0.9rem; line-height: 1.8; font-weight: 300; margin: 0; }

/* ── VISION MISSION ── */
.vm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px; margin-top: 32px;
}
.vm-grid-single {
    grid-template-columns: 1fr;
    max-width: 680px;
    margin-left: auto;
    margin-right: auto;
}
.vm-card { padding: 32px; position: relative; overflow: hidden; }
.vm-number { margin-bottom: 12px; }
.about-kicker { margin-bottom: 24px; position: relative; z-index: 1; }


.vm-card.vision:hover  { box-shadow: none; }

.vm-divider {
    border: none;
    border-top: 1px solid var(--nev-line-strong);
    margin: 32px 0;
}

.vm-tag {
    font-size: 12px; font-weight: 600; letter-spacing: 0.04em;
    color: var(--nev-muted); margin-bottom: 8px; display: block;}
.vm-card h2 { font-size: 1.3rem; font-weight: 700; color: var(--nev-ink); margin-bottom: 16px; }
.vm-card p  { color: var(--nev-muted); font-size: 0.88rem; line-height: 1.8; font-weight: 300; }

.vm-list { list-style: none; padding: 0; margin: 0; }
.vm-list li {
    color: var(--nev-muted); font-size: 0.85rem; line-height: 1.7; font-weight: 300;
    padding: 9px 0; border-bottom: 1px solid var(--nev-line);
    display: flex; gap: 12px; align-items: flex-start;
}
.vm-list li:last-child { border-bottom: none; }
.vm-bullet {
    width: 4px; height: 4px; min-width: 4px; border-radius: 50%;
    background: var(--nev-accent); margin-top: 9px; flex-shrink: 0;
}

/* ── CORE VALUES ── */
.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1px;
    background: var(--nev-surface);
    border: 1px solid var(--nev-line); border-radius: 8px; overflow: hidden; margin-top: 32px;
}
.value-item { background: var(--nev-bg); padding: 28px 24px; transition: background 0.3s; }

.value-icon {
    width: 36px; height: 36px; border-radius: 6px;
    border: 1px solid var(--nev-line); color: var(--nev-ink-2);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;}
.value-icon svg { width: 18px; height: 18px; }
.value-item h3 { font-size: 0.9rem; font-weight: 600; color: var(--nev-ink); margin: 0 0 8px; }
.value-item p  { font-size: 0.8rem; color: var(--nev-ink-2); line-height: 1.7; font-weight: 300; margin: 0; }

/* ── REVEAL ANIMATIONS ── */
.fade-in { animation: fadeIn 0.8s ease both; }
.fade-up { animation: fadeUp 0.9s ease both; }
.reveal  { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); }
.reveal.left  { transform: translateX(-24px); }
.reveal.right { transform: translateX(24px); }
.reveal.left.visible, .reveal.right.visible { transform: translateX(0); }

@keyframes fadeIn { from{opacity:0} to{opacity:1} }
@keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

/* ═══════════════════════════════════
   RESPONSIVE — max 768px
═══════════════════════════════════ */
@media (max-width: 768px) {

    .hero-wrap {
        min-height: 100vh;
        min-height: 100svh;
        padding-top: 70px;
        padding-bottom: 48px;
        justify-content: center;
        align-items: center;
    }

    .orb1 { width: 260px; height: 260px; opacity: 0.08; top: -80px; }
    .orb2 { display: none; }
    .grid-lines { background-size: 40px 40px; }
    .hero-title { letter-spacing: -0.5px; margin-bottom: 16px; }
    .hero-sub { font-size: 0.875rem; margin-bottom: 28px; }

    .hero-cta { flex-direction: column; width: 100%; max-width: 280px; gap: 10px; }
    .btn-primary, .btn-outline { width: 100%; text-align: center; padding: 14px 20px; }

    .stats-strip { grid-template-columns: 1fr; }
    .stat-item {
        border-right: none;
        border-bottom: 1px solid var(--nev-line);
        padding: 20px 16px;
    }
    .stat-item:last-child { border-bottom: none; }
    .stat-num { font-size: 1.8rem; }

    .inner-section { padding: 48px 20px 0; }
    .prose-grid { grid-template-columns: 1fr; gap: 14px; }

    .vm-grid { grid-template-columns: 1fr; gap: 16px; }
    .vm-card { padding: 28px 22px; }

    .vm-divider { margin: 24px 0; }

    .values-grid { grid-template-columns: repeat(2, 1fr); }
    .value-item { padding: 20px 16px; }
    .value-item:hover { background: var(--nev-bg); }

    .reveal.left, .reveal.right { transform: translateY(24px); }
}

/* ═══════════════════════════════════
   RESPONSIVE — max 420px (iPhone SE)
═══════════════════════════════════ */
@media (max-width: 420px) {
    .hero-wrap { padding-top: 60px; } /* ← DIPERBAIKI: 100px → 60px */
    .values-grid { grid-template-columns: 1fr; }
    .stat-num { font-size: 1.6rem; }
    .vm-card { padding: 22px 18px; }
    .value-item { padding: 18px 14px; }
    .hero-cta { max-width: 100%; }
}
</style>
@endpush

@push('scripts')
<script>
const revealEls = document.querySelectorAll('.reveal');
const observer  = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.12 });
revealEls.forEach(el => observer.observe(el));
</script>
@endpush
