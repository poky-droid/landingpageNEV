
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

.wrap1 {
  width: 100%;
  max-width: 1180px;
  margin: 0 auto;

  padding: clamp(32px, 8vw, 80px) 16px;

  display: flex;
  flex-direction: column;
  align-items: center;
  gap: clamp(28px, 5vw, 48px);

  background: var(--nev-surface);
  backdrop-filter: blur(1px);
  -webkit-backdrop-filter: blur(1px);

  border: 1px solid var(--nev-line);
  border-radius: 8px;
}

.eyebrow {
  font-size: 10px;
  letter-spacing: 4px;
  text-transform: uppercase;
  color: var(--nev-ink);
  display: flex;
  align-items: center;
  gap: 10px;
}
.eyebrow::before, .eyebrow::after {
  content: '';
  width: clamp(16px, 4vw, 32px);
  height: 1px;
  background: rgb(var(--nev-ink-rgb) / 0.006);
}

.heading {
  font-size: clamp(2rem, 8vw, 3.5rem);
  font-weight: 700;
  color: var(--nev-ink);
  text-align: center;
  line-height: 1.1;
  letter-spacing: -1px;
}
.heading span { color: var(--nev-accent); }

.sub {
  font-size: clamp(12px, 2vw, 13px);
  color: var(--nev-ink-2);
  text-align: center;
  line-height: 1.8;
  max-width: min(340px, 90vw);
}

.stats {
  display: flex;
  gap: clamp(20px, 5vw, 48px);
  align-items: center;
  flex-wrap: wrap;
  justify-content: center;
}
.stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}
.stat-num {
  font-size: clamp(16px, 4vw, 22px);
  font-weight: 700;
  color: var(--nev-ink);
}
.stat-num span { color: var(--nev-accent-text); }
.stat-label {
  font-size: 10px;
  color: var(--nev-ink);
  letter-spacing: 2px;
  text-transform: uppercase;
}
@media (max-width: 480px) { .stat-label { letter-spacing: 1px; white-space: nowrap; font-size: 9px; } }
.stat-divider {
  width: 1px;
  height: 32px;
  background: var(--nev-surface);
}

@media (max-width: 768px) {
  .wrap1 {
    padding: clamp(28px, 6vw, 44px) 20px;
    gap: 28px;
    border-radius: 12px;
  }
  .heading {
    font-size: clamp(1.8rem, 7vw, 2.8rem);
  }
  .sub {
    font-size: 12px;
    line-height: 1.65;
  }
  .stats {
    gap: 20px;
  }
  .stat-num {
    font-size: 20px;
  }
}

@media (max-width: 480px) {
  .stat-divider { display: none; }
  .stats {
    gap: 16px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    width: 100%;
  }
}
</style>

<div class="wrap1">
  <p class="eyebrow">Open Source</p>
  <h2 class="heading">Our<br><span>Repository</span></h2>
  <p class="sub">All learning materials, source code, and documentation are openly available. Explore, fork, and contribute.</p>

  <a class="nev-btn nev-btn-primary" id="repo-btn" href="https://medium.networkevolution.my.id" target="_blank" rel="noopener" data-transition="medium">Visit our repository</a>

  <div class="stats">
    <div class="stat">
      <span class="stat-num">{{ $totalModul ?? 0 }}</span>
      <span class="stat-label">Modules</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <span class="stat-num">{{ $totalDivisi ?? 3 }}</span>
      <span class="stat-label">Divisions</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat">
      <span class="stat-num">100<span>%</span></span>
      <span class="stat-label">Open Source</span>
    </div>
  </div>
</div>

@include('pages.modul._list')
