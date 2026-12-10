@extends('pages.layout.master')

@section('title', 'Cyber Security Division')

@section('content')
<div class="cyber-grid-overlay"></div>

<div class="page-container">

  <!-- HERO -->
  <section class="hero">
    <div class="hero-top-nav">
      <a href="{{ url('/#divisions') }}" class="nev-btn nev-btn-secondary nev-btn-sm back-nav-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>Back to divisions</span>
      </a>
    </div>
    <div class="hero-label">DIVISION DETAIL — CYBER SECURITY</div>
    <h1 class="hero-title">CYBER<span>SEC</span></h1>
    <p class="hero-desc">
      Protects digital assets, detects potential cyber threats, and responds to incidents in real time. From penetration testing and threat intelligence to SIEM, this team serves as the organization's primary line of security defense.
    </p>
    <div class="hero-tags">
      <span class="nev-tag">Penetration Testing</span>
      <span class="nev-tag">SIEM</span>
      <span class="nev-tag">Threat Intelligence</span>
      <span class="nev-tag">Incident Response</span>
      <span class="nev-tag">SOC</span>
      <span class="nev-tag">Forensics</span>
    </div>
  </section>

  <!-- THREAT TICKER -->
  <div class="ticker-wrap">
    <div class="ticker-label">LIVE THREATS</div>
    <div class="ticker-viewport">
      <div class="ticker-track">
        <span class="ticker-item">SQL INJECTION ATTEMPT — BLOCKED</span>
        <span class="ticker-item">PORT SCAN DETECTED — 192.168.4.21</span>
        <span class="ticker-item">BRUTE FORCE SSH — MITIGATED</span>
        <span class="ticker-item">MALWARE SIGNATURE MATCH — QUARANTINED</span>
        <span class="ticker-item">PHISHING URL FLAGGED — DOMAIN BLACKLISTED</span>
        <span class="ticker-item">PRIVILEGE ESCALATION ATTEMPT — DENIED</span>
        <span class="ticker-item">ANOMALOUS TRAFFIC — EAST-WEST ANALYSIS RUNNING</span>
        <span class="ticker-item">CVE-2024-3094 SCAN — PATCHED</span>
        <!-- duplicated for seamless loop -->
        <span class="ticker-item">SQL INJECTION ATTEMPT — BLOCKED</span>
        <span class="ticker-item">PORT SCAN DETECTED — 192.168.4.21</span>
        <span class="ticker-item">BRUTE FORCE SSH — MITIGATED</span>
        <span class="ticker-item">MALWARE SIGNATURE MATCH — QUARANTINED</span>
        <span class="ticker-item">PHISHING URL FLAGGED — DOMAIN BLACKLISTED</span>
        <span class="ticker-item">PRIVILEGE ESCALATION ATTEMPT — DENIED</span>
        <span class="ticker-item">ANOMALOUS TRAFFIC — EAST-WEST ANALYSIS RUNNING</span>
        <span class="ticker-item">CVE-2024-3094 SCAN — PATCHED</span>
      </div>
    </div>
  </div>

  <!-- TEAM SECTION (PERSIS DENGAN REFERENSI DESAIN) -->
  <section class="team-section">
    <div class="team-header">
      <div>
        <div class="section-label">DIVISION TALENT</div>
        <h2 class="section-title">Team Members</h2>
      </div>
      <div class="team-count">{{ $totalAnggota }} ACTIVE MEMBERS</div>
    </div>

    @include('pages.divisions._members')
  </section>

  <!-- STATS -->
  <div class="stats">
    <div class="stat-item">
      <div class="stat-number">{{ $totalAnggota }}</div>
      <div class="stat-label">Active Members</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">24/7</div>
      <div class="stat-label">SOC Operations</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">1.2K+</div>
      <div class="stat-label">Threats Blocked / Month</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">&lt;4m</div>
      <div class="stat-label">Avg. Response Time</div>
    </div>
  </div>

  <!-- CONTENT GRID -->
  <div class="content-grid">
    <!-- RESPONSIBILITIES -->
    <div class="content-left">
      <div class="section-label">RESPONSIBILITIES &amp; ROLES</div>
      <h2 class="section-title">Division Focus Areas</h2>
      <ul class="resp-list">
        <li class="resp-item">
          <span class="resp-num">01</span>
          <span class="resp-text">
            <strong>Penetration Testing &amp; Red Teaming</strong>
            Controlled cyberattack simulations against systems, networks, and web applications to identify security gaps before they are exploited by outside parties.
          </span>
        </li>
        <li class="resp-item">
          <span class="resp-num">02</span>
          <span class="resp-text">
            <strong>Security Operations Center (SOC)</strong>
            24/7 threat monitoring through SIEM log correlation, system behavior anomaly detection, and rapid incident response coordination.
          </span>
        </li>
        <li class="resp-item">
          <span class="resp-num">03</span>
          <span class="resp-text">
            <strong>Threat Intelligence</strong>
            Collects, analyzes, and disseminates the latest cyber threat intelligence to strengthen a proactive security defense posture.
          </span>
        </li>
        <li class="resp-item">
          <span class="resp-num">04</span>
          <span class="resp-text">
            <strong>Vulnerability Management</strong>
            Continuous identification, context-based risk assessment (CVE/CVSS), and periodic security patch audits.
          </span>
        </li>
        <li class="resp-item">
          <span class="resp-num">05</span>
          <span class="resp-text">
            <strong>Digital Forensics &amp; Incident Response</strong>
            In-depth post-incident investigation, digital evidence preservation, root-cause analysis, and comprehensive forensic reporting.
          </span>
        </li>
      </ul>
    </div>

    <!-- TOOLS & TECH STACK -->
    <div class="content-right">
      <div class="section-label">TOOLS &amp; TECHNOLOGY</div>
      <h2 class="section-title">Featured Tech Stack</h2>
      <div class="tools-grid">
        <div class="tool-card">
          <div class="tool-icon">PENTEST</div>
          <div class="tool-name">Metasploit</div>
          <div class="tool-desc">Industry-standard penetration framework for exploit-based security audits and mitigation reporting.</div>
        </div>
        <div class="tool-card">
          <div class="tool-icon">SIEM</div>
          <div class="tool-name">Wazuh / Splunk</div>
          <div class="tool-desc">Enterprise SIEM platform for log aggregation, threat-detection rule correlation, and automated response.</div>
        </div>
        <div class="tool-card">
          <div class="tool-icon">RECONNAISSANCE</div>
          <div class="tool-name">Nmap / Shodan</div>
          <div class="tool-desc">Network attack-surface mapping, open-port scanning, and digital asset exposure auditing.</div>
        </div>
        <div class="tool-card">
          <div class="tool-icon">FORENSICS</div>
          <div class="tool-name">Autopsy / Volatility</div>
          <div class="tool-desc">Digital forensics tooling for memory dump analysis, system artifacts, and cyber incident reconstruction.</div>
        </div>
        <div class="tool-card">
          <div class="tool-icon">MALWARE</div>
          <div class="tool-name">Cuckoo Sandbox</div>
          <div class="tool-desc">Automated isolated environment for detonating suspicious file samples and extracting Indicators of Compromise (IoC).</div>
        </div>
        <div class="tool-card">
          <div class="tool-icon">VULN SCAN</div>
          <div class="tool-name">Nessus / OpenVAS</div>
          <div class="tool-desc">Vulnerability scanners backed by an up-to-date CVE database for periodic security audits and prioritized mitigation.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ACTIVE OPERATIONS -->
  <section class="incident-section">
    <div class="incident-header">
      <div>
        <div class="section-label">ACTIVE OPERATIONS</div>
        <h2 class="section-title">Current Activities &amp; Research</h2>
      </div>
      <div class="live-indicator">
        <span class="blink-dot"></span>LIVE STATUS
      </div>
    </div>
    <div class="incident-row">
      <div class="incident-idx">01</div>
      <div>
        <div class="incident-name">Red Teaming Simulation — Internal Infrastructure</div>
        <div class="incident-desc">Resilience testing of the Blue Team's defenses through planned cyberattack simulations on the laboratory's internal servers.</div>
      </div>
    </div>
    <div class="incident-row">
      <div class="incident-idx">02</div>
      <div>
        <div class="incident-name">Vulnerability Patch Audit — Web Application Stack</div>
        <div class="incident-desc">Audit and remediation of critical vulnerabilities in the web application stack based on the latest security bulletins.</div>
      </div>
    </div>
    <div class="incident-row">
      <div class="incident-idx">03</div>
      <div>
        <div class="incident-name">Zero-Trust Architecture Implementation — Phase 2</div>
        <div class="incident-desc">Enforcement of layered identity verification policies, network micro-segmentation, and the principle of least privilege.</div>
      </div>
    </div>
    <div class="incident-row">
      <div class="incident-idx">04</div>
      <div>
        <div class="incident-name">Proactive Threat Hunting — Lateral Movement Indicators</div>
        <div class="incident-desc">Proactive hunting for hidden threats using behavioral log analysis to detect potential intruders inside the network.</div>
      </div>
    </div>
  </section>



</div>

<!-- UNIVERSAL FOOTER -->
@include('pages.footer.conten')
@endsection

@push('styles')
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --red: #FF3131;
    --red-dim: rgba(255, 0, 51, 0.15);
    --bg: var(--nev-bg);
    --bg2: var(--nev-surface);
    --bg3: var(--nev-surface-2);
    --text: var(--nev-ink);
    --muted: var(--nev-muted);
    --border: var(--nev-line);
  }

  html { scroll-behavior: smooth; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--nev-font);
    overflow-x: hidden;
  }

  /* NOISE / CYBER GRID OVERLAY */
  .cyber-grid-overlay {
    position: fixed;
    inset: 0;
    background-image: 
        linear-gradient(rgba(255, 49, 49, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 49, 49, 0.035) 1px, transparent 1px);
    background-size: 48px 48px;
    pointer-events: none;
    z-index: 0;
  }

  .page-container {
    position: relative;
    z-index: 1;
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 16px;
    box-sizing: border-box;
  }

  /* HERO */
  .hero {
    padding: 120px 0 60px;
    position: relative;
    border-bottom: 1px solid var(--border);
    overflow: hidden;
  }

  /* Laser Scanning Line Animation - Crisp, thin & subtle */
  .hero::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, rgba(255, 49, 49, 0.25) 20%, var(--nev-accent) 50%, rgba(255, 49, 49, 0.25) 80%, transparent 100%);
    box-shadow: none;
    animation: scanline 4.5s linear infinite;
    opacity: 0.4;
    pointer-events: none;
    z-index: 5;
  }

  @keyframes scanline {
    0%   { top: 0%; opacity: 0; }
    8%   { opacity: 0.4; }
    92%  { opacity: 0.4; }
    100% { top: 100%; opacity: 0; }
  }

  .hero-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--nev-accent-text);
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 20px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
  }

  .hero-label::before {
    content: '';
    width: 24px;
    height: 1px;
    background: var(--red);
  }

  .hero-title {
    font-family: var(--nev-font);
    font-size: clamp(48px, 9vw, 100px);
    font-weight: 900;
    line-height: 0.98;
    letter-spacing: -0.04em;
    color: var(--text);
    margin-bottom: 28px;
    text-transform: uppercase;
  }

  .hero-title span { color: var(--red); text-shadow: none; }

  .hero-desc {
    max-width: 580px;
    font-size: 15px;
    color: var(--muted);
    line-height: 1.8;
  }

  .hero-tags {
    display: flex;
    gap: 12px;
    margin-top: 36px;
    flex-wrap: wrap;
  }

  /* THREAT TICKER */
  .ticker-wrap {
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    background: var(--nev-bg);
    display: flex;
    align-items: center;
    overflow: hidden;
    height: 40px;
    position: relative;
    z-index: 5;
  }

  .ticker-label {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 9.5px;
    font-weight: 600;
    color: #fff;
    background: var(--nev-accent-strong);
    padding: 0 18px;
    height: 100%;
    display: flex;
    align-items: center;
    letter-spacing: 2px;
    white-space: nowrap;
    flex-shrink: 0;
    position: relative;
    z-index: 10;
  }

  .ticker-viewport {
    flex: 1;
    overflow: hidden;
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
  }

  .ticker-track {
    display: flex;
    align-items: center;
    gap: 50px;
    width: max-content;
    animation: ticker 28s linear infinite;
    white-space: nowrap;
    will-change: transform;
    padding-left: 20px;
  }

  .ticker-wrap:hover .ticker-track {
    animation-play-state: paused;
  }

  .ticker-item {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 10px;
    color: var(--nev-muted);
    letter-spacing: 1px;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
  }

  .ticker-item::before {
    content: '▸';
    color: var(--nev-accent-strong);
    font-size: 9px;
    line-height: 1;
  }

  @keyframes ticker {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
  }

  /* TEAM SECTION */
  .team-section {
    padding: 60px 0 70px;
    border-bottom: 1px solid var(--border);
  }

  .team-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .section-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--nev-accent-text);
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 8px;
  }

  .section-title {
    font-size: clamp(1.8rem, 3.2vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    color: var(--nev-ink);
    margin: 0;
  }

  .team-count {
    font-size: 11px;
    letter-spacing: 2px;
    color: var(--muted);
    font-weight: 600;
    text-transform: uppercase;
  }

  .team-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    background: transparent;
    border-top: 1px solid var(--border);
    border-left: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
  }

  .member-card {
    background: var(--nev-bg);
    border-right: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 36px 28px;
    transition: background 0.25s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
    cursor: default;
    height: 100%;
  }

  /* RED ACCENT LINE ON LEFT BORDER UPON HOVER */

  .member-card:hover {
    background: var(--nev-surface);
  }


  .member-circle-wrap {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: var(--nev-surface);
    overflow: hidden;
    margin: 0 0 24px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    position: relative;
    box-shadow: 0 8px 24px rgb(var(--nev-shadow-rgb) / 0.072);
    flex-shrink: 0;
  }

  .member-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
    transition: transform 0.35s ease;
  }

  .member-card:hover .member-avatar-img {
    transform: scale(1.08);
  }

  .member-initials-fallback {
    width: 100%;
    height: 100%;
    background: var(--nev-surface);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    user-select: none;
    transition: transform 0.35s ease;
  }

  .member-card:hover .member-initials-fallback {
    transform: scale(1.06);
  }

  .member-initials-text {
    font-family: var(--nev-font);
    font-size: 38px;
    font-weight: 800;
    color: var(--nev-ink);
    letter-spacing: -0.04em;
    line-height: 1;
    display: flex;
    align-items: baseline;
  }

  .member-initials-text .dot {
    color: var(--nev-accent);
    font-size: 42px;
    line-height: 0;
    margin-left: 2px;
  }

  .member-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--nev-ink);
    margin-bottom: 6px;
    line-height: 1.3;
    letter-spacing: -0.01em;
    text-transform: capitalize;
  }

  .member-role {
    font-size: 0.82rem;
    color: var(--muted);
    margin-bottom: 18px;
    line-height: 1.4;
  }

  /* STATS ROW */
  .stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid var(--nev-line-strong);
    border-bottom: 1px solid var(--border);
  }

  .stat-item {
    padding: 40px 24px;
    border-right: 1px solid var(--border);
    position: relative;
    overflow: hidden;
    transition: background 0.3s;
  }

  .stat-item:last-child { border-right: none; }
  .stat-item:hover { background: var(--bg2); }



  .stat-label {
    font-size: 11px;
    color: var(--muted);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    font-weight: 500;
  }

  /* CONTENT GRID */
  .content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-bottom: 1px solid var(--border);
  }

  .content-left {
    padding: 60px 36px 60px 0;
    border-right: 1px solid var(--border);
  }

  .content-right {
    padding: 60px 0 60px 36px;
  }

  .resp-list {
    list-style: none;
    display: flex;
    flex-direction: column;
  }

  .resp-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 22px 0;
    border-bottom: 1px solid var(--border);
  }

  .resp-item:last-child { border-bottom: none; }

  .resp-num {
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    color: var(--nev-muted);
    min-width: 24px;
    padding-top: 2px;
  }

  .resp-text {
    font-size: 14px;
    color: var(--muted);
    line-height: 1.7;
  }

  .resp-text strong {
    display: block;
    color: var(--text);
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 4px;
  }

  /* TOOLS GRID */
  .tools-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
  }

  .tool-card {
    background: var(--nev-bg);
    padding: 24px;
    transition: background 0.2s;
  }

  .tool-card:hover { background: var(--nev-surface); }

  .tool-icon {
    font-size: 11px;
    font-weight: 600;
    color: var(--nev-muted);
    letter-spacing: 0.04em;
    margin-bottom: 8px;
  }

  .tool-name {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--nev-ink);
  }

  .tool-desc {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.6;
  }

  /* ACTIVE ENGAGEMENTS */
  .incident-section {
    padding: 60px 0 70px;
    border-bottom: 1px solid var(--border);
  }

  .incident-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .live-indicator {
    display: flex;
    align-items: center;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.5px;
    color: var(--muted);
  }

  .blink-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--red);
    animation: blink 1.2s ease infinite;
    margin-right: 8px;
    box-shadow: none;
  }

  @keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.2; }
  }

  .incident-row {
    display: grid;
    grid-template-columns: 60px 1fr;
    gap: 24px;
    padding: 24px 0;
    border-bottom: 1px solid var(--border);
    align-items: baseline;
  }

  .incident-row:last-child { border-bottom: none; }

  .incident-idx {
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    color: var(--nev-muted);
  }

  .incident-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--nev-ink);
    margin-bottom: 6px;
  }

  .incident-desc {
    font-size: 13px;
    color: var(--muted);
    line-height: 1.6;
  }

  /* TOP NAV BREADCRUMB */
  .hero-top-nav {
    margin-bottom: 24px;
    display: flex;
    align-items: center;
  }


  .back-nav-btn svg {
    width: 14px;
    height: 14px;
    transition: transform 0.2s ease;
  }

  .back-nav-btn:hover svg {
    transform: translateX(-3px);
    stroke: var(--red);
  }

  /* FOOTER */
  .division-footer {
    border-top: 1px solid var(--border);
    padding: 36px clamp(24px, 5vw, 60px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
  }

  .footer-left {
    font-size: 11px;
    color: var(--muted);
    letter-spacing: 1.5px;
    text-transform: uppercase;
  }

  .footer-top-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--muted);
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    transition: color 0.2s ease;
  }

  .footer-top-btn:hover {
    color: var(--nev-ink);
  }

  /* RESPONSIVE */
  @media (max-width: 992px) {
    .content-grid { grid-template-columns: 1fr; }
    .content-left { border-right: none; border-bottom: 1px solid var(--border); }
  }

  @media (max-width: 768px) {
    .hero {
      padding: 90px 0 40px;
    }
    .hero-title {
      font-size: clamp(38px, 9vw, 64px);
    }
    .hero-desc {
      font-size: 0.92rem;
      line-height: 1.65;
    }
    .section-title {
      font-size: clamp(1.45rem, 5vw, 1.95rem);
    }
    .team-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }
    .member-name {
      font-size: 1rem;
    }
    .member-role {
      font-size: 0.8rem;
    }
    .tools-grid {
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .tool-name {
      font-size: 15px;
    }
    .tool-desc {
      font-size: 12px;
    }
    .content-left, .content-right {
      padding: 36px 0;
    }
    .stats {
      grid-template-columns: repeat(2, 1fr);
    }
    .stat-item {
      padding: 24px 16px;
    }
    .stat-number, .stat-num {
      font-size: clamp(1.45rem, 5vw, 1.85rem);
    }
    .team-section {
      padding: 40px 0 50px;
    }
    .ticker-label {
      padding: 0 14px;
      font-size: 9px;
      letter-spacing: 1px;
    }
  }

  @media (max-width: 480px) {
    .team-grid {
      grid-template-columns: 1fr;
    }
    .stats {
      grid-template-columns: 1fr;
    }
    .stat-item {
      border-right: none;
      border-bottom: 1px solid var(--border);
    }
    .hero-tags {
      gap: 6px;
    }
    .hero-top-nav {
      margin-bottom: 24px;
    }
    .back-nav-btn {
      font-size: 10px;
      padding: 7px 14px;
    }
  }
</style>
@endpush
