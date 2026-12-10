<div class="wrap">
  <div class="top-row">
    <!-- JUDUL SECTION: DIVISI RISET (PUTIH & AKSEN MERAH SENADA DENGAN APA ITU NEV) -->
    <div class="division-header-wrap">
      <div class="division-tag-pill">RESEARCH FOCUS</div>
      <h2 class="division-title">Research <span class="nev-wipe">Divisions</span></h2>
    </div>

    <!-- KONTEN UTAMA: HEADLINE & STATS SEJAJAR LURUS KESAMPING -->
    <div class="headline-stats-row">
      <div class="headline-col">
        <h3 class="headline">Exploring 3 Core Areas of <span>Digital Technology</span></h3>
        <p class="top-desc">Three specialized research units that work together to secure, connect, and manage modern infrastructure.</p>
      </div>

      <div class="stats-row">
        <div class="stat-box"><div class="stat-num">3</div><div class="stat-lbl">Research Divisions</div></div>
        <div class="divider"></div>
        <div class="stat-box"><div class="stat-num">{{ $totalAnggota ?? 0 }}</div><div class="stat-lbl">Active Members</div></div>
        <div class="divider"></div>
        <div class="stat-box"><div class="stat-num">100%</div><div class="stat-lbl">Collaborative</div></div>
      </div>
    </div>
  </div>

  <hr class="line">

  <div class="division-list" id="divList">

    <!-- DIVISI 1 -->
    <div class="division-item" data-index="0">
      <span class="num nev-num">01</span>
      <h1>Sysadmin</h1>
      <div class="tags">
        <span class="nev-tag">Linux</span>
        <span class="nev-tag">Windows Server</span>
        <span class="nev-tag">Automation</span>
      </div>
      <span class="arrow">→</span>
    </div>
    <div class="detail-panel" id="detail-0">
      <div class="detail-inner">
        <p class="detail-desc">Manages and maintains server infrastructure, operating systems, and network services so the entire computing ecosystem runs smoothly 24/7. From configuration and automation to performance and availability monitoring.</p>
        <div class="detail-meta">
          <div class="meta-item"><span class="meta-label">Focus Area</span><span class="meta-value">Servers & Cloud Infrastructure</span></div>
          <div class="meta-item"><span class="meta-label">Core Technologies</span><span class="meta-value">Ansible, Nagios, Proxmox</span></div>
          <div class="meta-item"><span class="meta-label">Total Members</span><span class="meta-value">{{ $totalSysadminMembers ?? 0 }} Members</span></div>
        </div>
      </div>
    </div>
    <div class="see-more-wrap" id="see-more-0">
      <a href="/Sysadmin" class="nev-btn nev-btn-secondary nev-btn-sm">View division details</a>
    </div>

    <!-- DIVISI 2 -->
    <div class="division-item" data-index="1">
      <span class="num nev-num">02</span>
      <h1>Cyber Security</h1>
      <div class="tags">
        <span class="nev-tag">Penetration Testing</span>
        <span class="nev-tag">OSINT</span>
        <span class="nev-tag">Forensics</span>
      </div>
      <span class="arrow">→</span>
    </div>
    <div class="detail-panel" id="detail-1">
      <div class="detail-inner">
        <p class="detail-desc">Protects digital assets and infrastructure from cyber threats through vulnerability analysis, ethical hacking, periodic security audits, and incident handling to preserve system integrity and resilience.</p>
        <div class="detail-meta">
          <div class="meta-item"><span class="meta-label">Focus Area</span><span class="meta-value">Offensive & Defensive Security</span></div>
          <div class="meta-item"><span class="meta-label">Core Technologies</span><span class="meta-value">Burp Suite, Metasploit, Wireshark</span></div>
          <div class="meta-item"><span class="meta-label">Total Members</span><span class="meta-value">{{ $totalCybersecurityMembers ?? 0 }} Members</span></div>
        </div>
      </div>
    </div>
    <div class="see-more-wrap" id="see-more-1">
      <a href="/Cyber-Security" class="nev-btn nev-btn-secondary nev-btn-sm">View division details</a>
    </div>

    <!-- DIVISI 3 -->
    <div class="division-item" data-index="2">
      <span class="num nev-num">03</span>
      <h1>Network</h1>
      <div class="tags">
        <span class="nev-tag">Routing</span>
        <span class="nev-tag">Firewall</span>
        <span class="nev-tag">VPN</span>
      </div>
      <span class="arrow">→</span>
    </div>
    <div class="detail-panel" id="detail-2">
      <div class="detail-inner">
        <p class="detail-desc">Designs and optimizes reliable, high-speed, and secure network architectures. From enterprise router &amp; switch configuration to modern network security protocols.</p>
        <div class="detail-meta">
          <div class="meta-item"><span class="meta-label">Focus Area</span><span class="meta-value">Network Architecture & Connectivity</span></div>
          <div class="meta-item"><span class="meta-label">Core Technologies</span><span class="meta-value">Cisco, pfSense, GNS3</span></div>
          <div class="meta-item"><span class="meta-label">Total Members</span><span class="meta-value">{{ $totalNetworkingMembers ?? 0 }} Members</span></div>
        </div>
      </div>
    </div>
    <div class="see-more-wrap" id="see-more-2">
      <a href="/Network" class="nev-btn nev-btn-secondary nev-btn-sm">View division details</a>
    </div>
</br>


  </div>

  <!-- <div class="bottom-row">
    <p class="cta-text">Interested in joining? <span>We're always open to new talent.</span></p>
    <button class="join-btn">Join Us</button>
  </div> -->
</div>

<script>
  const items = document.querySelectorAll('.division-item');
  items.forEach(item => {
    item.addEventListener('click', () => {
      const idx = item.dataset.index;
      const panel = document.getElementById('detail-' + idx);
      const seeMore = document.getElementById('see-more-' + idx);
      const isOpen = panel.classList.contains('open');

      document.querySelectorAll('.detail-panel').forEach(p => p.classList.remove('open'));
      document.querySelectorAll('.see-more-wrap').forEach(s => s.classList.remove('open'));
      document.querySelectorAll('.division-item').forEach(i => i.classList.remove('active'));

      if (!isOpen) {
        panel.classList.add('open');
        seeMore.classList.add('open');
        item.classList.add('active');
      }
    });
  });
</script>

<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  .wrap {
    background: transparent;
    color: var(--nev-ink);
    padding: 50px 16px 85px;
    max-width: 1180px;
    width: 100%;
    margin: 0 auto;
    font-family: var(--nev-font);
    position: relative;
    z-index: 2;
  }

  /* TOP ROW */
  .top-row {
    margin-bottom: 48px;
    width: 100%;
  }

  /* HEADER SECTION: DIVISI RISET (JARAK ATAS & BAWAH SAMA PERSIS 50PX) */
  .division-header-wrap {
    text-align: center;
    margin: 0 auto 50px;
    width: 100%;
    position: relative;
  }

  /* Ambient Glow Merah Halus di Bagian Tengah Header */
  .division-header-wrap::before {
    content: "";
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 440px;
    height: 160px;
    background: radial-gradient(circle, rgba(255, 49, 49, 0.2) 0%, transparent 70%);
    filter: blur(45px);
    pointer-events: none;
    z-index: 0;
  }

  .division-tag-pill {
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

  .division-title {
    font-size: clamp(1.65rem, 2.4vw, 2.15rem);
    font-weight: 700;
    color: var(--nev-ink);
    line-height: 1.2;
    letter-spacing: -0.4px;
    margin: 0;
    text-align: center;
  }

  .division-title .title-accent {
    color: var(--nev-ink);
    text-shadow: none;
  }

  .headline-stats-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 40px;
    width: 100%;
  }

  .headline-col {
    max-width: 580px;
    flex: 1;
  }

  .headline {
    font-size: clamp(1.22rem, 1.6vw, 1.48rem);
    font-weight: 700;
    line-height: 1.35;
    color: var(--nev-ink);
    margin-bottom: 12px;
    letter-spacing: -0.3px;
  }
  .headline span {
    color: var(--nev-accent);
    text-shadow: none;
  }

  .top-desc {
    color: var(--nev-ink-2);
    font-size: 14px;
    line-height: 1.7;
    max-width: 480px;
    margin: 0;
  }

  /* STATS (SEJAJAR LURUS KESAMPING SAMA HEADLINE) */
  .stats-row {
    display: flex;
    gap: 28px;
    align-items: center;
    flex-shrink: 0;
    padding-top: 6px;
  }
  .stat-box { text-align: center; }
  .stat-num {
    font-size: 2.1rem;
    font-weight: 800;
    color: var(--nev-ink);
    text-shadow: none;
    line-height: 1;
    font-family: 'IBM Plex Mono', monospace;
  }
  .stat-lbl {
    font-size: 11px;
    color: var(--nev-ink-2);
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 6px;
    font-weight: 600;
  }
  .divider {
    width: 1px;
    height: 44px;
    background: var(--nev-surface-2);
  }

  /* HR */
  hr.line {
    border: none;
    border-top: 1px solid var(--nev-line);
    margin: 0 0 10px;
  }

  /* DIVISION LIST */
  .division-list { display: flex; flex-direction: column; }

  .division-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 28px 0;
    border-bottom: 1px solid var(--nev-line);
    cursor: pointer;
    transition: 0.3s;
    gap: 12px;
  }

  .division-item .num {
    min-width: 36px;
    flex-shrink: 0;
    transition: color 0.2s ease;
  }

  .division-item h1 {
    font-family: var(--nev-font);
    font-size: clamp(1.45rem, 2.2vw, 1.95rem);
    font-weight: 700;
    color: var(--nev-ink-2);
    letter-spacing: -0.3px;
    line-height: 1.25;
    transition: color 0.3s ease, text-shadow 0.3s ease;
    flex: 1;
    margin: 0;
    text-transform: capitalize;
  }

  .division-item .tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: flex-end;
    flex: 1;
    max-width: 300px;
  }

  .arrow {
    font-size: 1.4rem;
    color: var(--nev-ink);
    transition: 0.3s;
    flex-shrink: 0;
  }

  .division-item:hover .num,
  .division-item.active .num {
    color: var(--nev-ink);
    text-shadow: none;
  }

  .division-item:hover h1 {
    color: var(--nev-ink);
    text-shadow: none;
  }
  .division-item:hover .arrow {
    color: var(--nev-ink);
    transform: translateX(8px);
  }
  .division-item:hover .tag {
    border-color: var(--nev-line-strong);
    color: var(--nev-muted);
  }

  .division-item.active h1 {
    color: var(--nev-ink);
    text-shadow: none;
  }
  .division-item.active .arrow {
    color: var(--nev-ink);
  }
  .division-item.active .tag {
    border-color: var(--nev-line-strong);
    color: var(--nev-muted);
  }

  /* DETAIL PANEL */
  .detail-panel {
    overflow: hidden;
    max-height: 0;
    transition: max-height 0.4s ease, opacity 0.3s;
    opacity: 0;
  }
  .detail-panel.open {
    max-height: 400px;
    opacity: 1;
  }

  .detail-inner {
    padding: 24px 0 24px 48px;
    display: flex;
    gap: 40px;
    align-items: flex-start;
  }

  .detail-desc {
    color: var(--nev-muted);
    font-size: 14px;
    line-height: 1.8;
    max-width: 420px;
  }

  .detail-meta {
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 160px;
  }
  .meta-item { display: flex; flex-direction: column; gap: 2px; }
  .meta-label {
    font-size: 10px;
    color: var(--nev-ink);
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  .meta-value { font-size: 13px; color: var(--nev-muted); }

  /* SEE MORE */
  .see-more-wrap {
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: max-height 0.4s ease, opacity 0.3s;
    border-bottom: 1px solid var(--nev-line);
  }
  .see-more-wrap .nev-btn { margin: 12px 0 12px 48px; }
  .see-more-wrap.open {
    max-height: 72px;
    opacity: 1;
  }

  /* BOTTOM ROW */
  .bottom-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 50px;
    padding-top: 30px;
    border-top: 1px solid var(--nev-line);
    gap: 20px;
  }
  .cta-text { color: var(--nev-ink-2); font-size: 13px; }
  .cta-text span { color: var(--nev-accent-text); }

  /* TABLET */
  @media (max-width: 768px) {
    .wrap { padding: 40px 20px 70px; }

    .division-header-wrap {
      margin: 0 auto 40px;
    }

    .division-title {
      font-size: clamp(1.45rem, 5vw, 1.85rem);
    }

    .headline-stats-row {
      flex-direction: column;
      gap: 24px;
    }
    .headline-col { max-width: 100%; }
    .headline { font-size: clamp(1.1rem, 3.5vw, 1.35rem); }
    .top-desc { max-width: 100%; }

    .stats-row {
      width: 100%;
      justify-content: flex-start;
      gap: 20px;
      padding-top: 0;
    }

    .division-item .tags { display: none; }
  }

  /* MOBILE */
  @media (max-width: 480px) {
    .wrap { padding: 32px 16px 50px; }

    .division-header-wrap {
      margin: 0 auto 32px;
    }

    .top-row { gap: 24px; margin-bottom: 32px; }

    .stats-row { gap: 16px; }
    .stat-num { font-size: 1.5rem; }

    .division-item { padding: 20px 0; gap: 8px; }
    .division-item .num { min-width: 28px; font-size: 10px; }
    .division-item h1 { font-size: clamp(1.2rem, 5vw, 1.45rem); }
    .arrow { font-size: 1.1rem; }

    .detail-panel.open { max-height: 500px; }

    .detail-inner {
      padding: 16px 0;
      flex-direction: column;
      gap: 20px;
    }
    .detail-desc { max-width: 100%; font-size: 13px; }
    .detail-meta {
      min-width: unset;
      width: 100%;
      flex-direction: row;
      flex-wrap: wrap;
      gap: 14px;
    }
    .meta-item { min-width: 120px; }

    .bottom-row {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }
  }
</style>