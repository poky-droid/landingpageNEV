<div class="hero-orbit-section">
    <!-- Kontainer dengan lebar & margin persis sama seperti navbar (max-width: 1180px) -->
    <div class="hero-orbit-container">
        
        <!-- ==========================================================
             SISTEM ORBIT 4 CINCIN KONSENTRIS (DIPERLUAS KE KANAN & KIRI)
             ========================================================== -->
        <div class="orbit-stage">
            
            <!-- CINCIN 1 (DALAM) - Diameter 380px -->
            <div class="orbit-ring ring-1">
                <div class="ring-arc arc-red-1"></div>

                <!-- 1. Cisco (Top: 0deg) -->
                <div class="orbit-spot spot-r1-top" title="Cisco Systems">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="cisco" color="#1BA0D7" />
                        <span class="icon-tooltip">Cisco</span>
                    </div>
                </div>

                <!-- 2. Linux (Right: 90deg) -->
                <div class="orbit-spot spot-r1-right" title="Linux Infrastructure">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="linux" color="#FCC624" />
                        <span class="icon-tooltip">Linux</span>
                    </div>
                </div>

                <!-- 3. Wireshark (Bottom: 180deg) -->
                <div class="orbit-spot spot-r1-bottom" title="Wireshark">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="wireshark" color="#1679A7" />
                        <span class="icon-tooltip">Wireshark</span>
                    </div>
                </div>

                <!-- 4. Python (Left: 270deg) -->
                <div class="orbit-spot spot-r1-left" title="Python Scripting">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="python" color="#3776AB" />
                        <span class="icon-tooltip">Python</span>
                    </div>
                </div>
            </div>

            <!-- CINCIN 2 (TENGAH-DALAM) - Diameter 540px -->
            <div class="orbit-ring ring-2">
                <div class="ring-arc arc-red-2"></div>

                <!-- 5. Cyber Security Shield (45deg) -->
                <div class="orbit-spot spot-r2-45" title="Cyber Security">
                    <div class="orbit-icon-card card-glow-red">
                        <span class="tech-text">AWS</span>
                        <span class="icon-tooltip">AWS</span>
                    </div>
                </div>

                <!-- 8. pfSense Firewall (315deg) -->
                <div class="orbit-spot spot-r2-315" title="pfSense Firewall">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="pfsense" />
                        <span class="icon-tooltip">pfSense</span>
                    </div>
                </div>
            </div>

            <!-- CINCIN 3 (TENGAH-LUAR) - Diameter 720px -->
            <div class="orbit-ring ring-3">
                <div class="ring-arc arc-red-3"></div>

                <!-- 9. Cloudflare (30deg) -->
                <div class="orbit-spot spot-r3-30" title="Cloudflare DDoS Defense">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="cloudflare" color="#F38020" />
                        <span class="icon-tooltip">Cloudflare</span>
                    </div>
                </div>

                <!-- 10. MikroTik (120deg) -->
                <div class="orbit-spot spot-r3-120" title="MikroTik RouterOS">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="mikrotik" />
                        <span class="icon-tooltip">MikroTik</span>
                    </div>
                </div>

                <!-- 11. Proxmox (210deg) -->
                <div class="orbit-spot spot-r3-210" title="Proxmox Virtualization">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="proxmox" color="#E57000" />
                        <span class="icon-tooltip">Proxmox</span>
                    </div>
                </div>

                <!-- 12. Metasploit (300deg) -->
                <div class="orbit-spot spot-r3-300" title="Metasploit Framework">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="metasploit" color="#2596CD" />
                        <span class="icon-tooltip">Metasploit</span>
                    </div>
                </div>
            </div>

            <!-- CINCIN 4 (PALING LUAR - BARU!) - Diameter 900px -->
            <div class="orbit-ring ring-4">
                <div class="ring-arc arc-red-4"></div>

                <!-- 13. Nmap / Network Scanner (60deg) -->
                <div class="orbit-spot spot-r4-60" title="Nmap Network Scanner">
                    <div class="orbit-icon-card">
                        <span class="tech-text">Nmap</span>
                        <span class="icon-tooltip">Nmap</span>
                    </div>
                </div>

                <!-- 14. Ansible / Automation (150deg) -->
                <div class="orbit-spot spot-r4-150" title="Ansible Automation">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="ansible" color="#EE0000" />
                        <span class="icon-tooltip">Ansible</span>
                    </div>
                </div>

                <!-- 15. Debian Linux (240deg) -->
                <div class="orbit-spot spot-r4-240" title="Debian Server">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="debian" color="#A81D33" />
                        <span class="icon-tooltip">Debian</span>
                    </div>
                </div>

                <!-- 16. Git / GitHub (330deg) -->
                <div class="orbit-spot spot-r4-330" title="GitHub Repository">
                    <div class="orbit-icon-card">
                        <x-tech-logo slug="github" />
                        <span class="icon-tooltip">GitHub</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- ==========================================================
             KONTEN TEKS DEAD-CENTER
             ========================================================== -->
        <div class="hero-center-box">
            
            <!-- Glassmorphism badge: 3 Divisions | Members -->
            <div class="nev-tag hero-badge">
                <span>3 divisions</span><span aria-hidden="true">&middot;</span><span>{{ $totalAnggota ?? 0 }} members</span>
            </div>

            <!-- Headline Utama (Font Bold Biasa 700) -->
            <h1 class="hero-main-title">
                Research Group<br>
                Network <span class="hero-title-accent">Evolution</span>
            </h1>

            <!-- Sub Hashtag (Pure Putih) -->
            <p class="hero-hashtag-white">
                #OraKonekOraKepenak
            </p>

            <!-- Baris Tombol Rounded Full -->
            <div class="hero-btn-row">
                <!-- Tombol 1: Aktif Merah dengan Animasi Panah Miring saat Hover -->
                <a href="#identitas" class="nev-btn nev-btn-primary">About us</a>

                <!-- Tombol 2: Stroke Outline Sampingnya -->
                <a href="#divisions" class="nev-btn nev-btn-secondary">Explore divisions</a>
            </div>

        </div>

    </div>
</div>

<style>
/* ==========================================================
   HERO ORBIT SECTION (DEAD-CENTER, LEBAR KANAN KIRI MEWAH)
   ========================================================== */
.hero-orbit-section {
    position: relative;
    flex: 1;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 85px 0 10px;
    margin: 0;
    background: radial-gradient(circle at center 48%, rgba(255, 49, 49, 0.12) 0%, rgb(var(--nev-ink-rgb) / 0.048) 60%, transparent 100%);
    overflow: hidden;
}

/* Lebar & Margin Persis Sama dengan Navbar */
.hero-orbit-container {
    max-width: 1180px;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    padding-left: 16px;
    padding-right: 16px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 520px;
}

/* ==========================================================
   STAGE ORBIT 4 CINCIN KONSENTRIS
   ========================================================== */
.orbit-stage {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 920px;
    height: 920px;
    pointer-events: none;
    z-index: 1;
}

/* Base Ring Orbit */
.orbit-ring {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border-radius: 50%;
    pointer-events: none;
}

/* Cincin 1 (Dalam): 380px */
.ring-1 {
    width: 380px;
    height: 380px;
    border: 1px dashed var(--nev-line);
    animation: orbitCW 36s linear infinite;
}

/* Cincin 2 (Tengah-Dalam): 540px */
.ring-2 {
    width: 540px;
    height: 540px;
    border: 1px dashed var(--nev-line-strong);
    animation: orbitCCW 48s linear infinite;
}

/* Cincin 3 (Tengah-Luar): 720px */
.ring-3 {
    width: 720px;
    height: 720px;
    border: 1px solid var(--nev-line);
    animation: orbitCW 64s linear infinite;
}

/* Cincin 4 (Paling Luar - Baru): 900px */
.ring-4 {
    width: 900px;
    height: 900px;
    border: 1px dashed var(--nev-line-strong);
    animation: orbitCCW 78s linear infinite;
}

/* Aksen Busur Merah Menyala */
.ring-arc {
    position: absolute;
    inset: -1px;
    border-radius: 50%;
    border: 2px solid transparent;
    pointer-events: none;
}
.arc-red-1 {
    border-top-color: var(--nev-line-strong);
    filter: drop-shadow(0 0 8px rgba(255, 49, 49, 0.35));
}
.arc-red-2 {
    border-bottom-color: var(--nev-line-strong);
    border-left-color: var(--nev-line-strong);
    filter: drop-shadow(0 0 10px rgba(255, 49, 49, 0.35));
}
.arc-red-3 {
    border-top-color: var(--nev-line-strong);
    filter: drop-shadow(0 0 6px rgba(255, 49, 49, 0.175));
}
.arc-red-4 {
    border-bottom-color: var(--nev-line-strong);
    border-right-color: var(--nev-line-strong);
    filter: drop-shadow(0 0 8px rgba(255, 49, 49, 0.35));
}

/* ==========================================================
   PENEMPATAN SPOT DENGAN PERSENTASE KELILING LINGKARAN
   ========================================================== */
.orbit-spot {
    position: absolute;
    transform: translate(-50%, -50%);
    pointer-events: auto;
}

/* Cincin 1 (0, 90, 180, 270) */
.spot-r1-top    { top: 0%; left: 50%; }
.spot-r1-right  { top: 50%; left: 100%; }
.spot-r1-bottom { top: 100%; left: 50%; }
.spot-r1-left   { top: 50%; left: 0%; }

/* Cincin 2 (45, 135, 225, 315) */
.spot-r2-45  { top: 14.64%; left: 85.36%; }
.spot-r2-135 { top: 85.36%; left: 85.36%; }
.spot-r2-225 { top: 85.36%; left: 14.64%; }
.spot-r2-315 { top: 14.64%; left: 14.64%; }

/* Cincin 3 (30, 120, 210, 300) */
.spot-r3-30  { top: 6.7%; left: 75%; }
.spot-r3-120 { top: 75%; left: 93.3%; }
.spot-r3-210 { top: 93.3%; left: 25%; }
.spot-r3-300 { top: 25%; left: 6.7%; }

/* Cincin 4 (60, 150, 240, 330) */
.spot-r4-60  { top: 25%; left: 93.3%; }
.spot-r4-150 { top: 93.3%; left: 75%; }
.spot-r4-240 { top: 75%; left: 6.7%; }
.spot-r4-330 { top: 6.7%; left: 25%; }

/* ==========================================================
   KARTU LOGO DENGAN COUNTER-ROTATION (SELALU TEGAK LURUS 100%)
   ========================================================== */
.orbit-icon-card {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgb(var(--nev-ink-rgb) / 0.113);
    border: 1px solid var(--nev-line);
    box-shadow: 0 8px 20px rgb(var(--nev-shadow-rgb) / 0.135);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    cursor: pointer;
    backdrop-filter: blur(10px);
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
}

/* Counter-Rotation agar Icon & Teks Tooltip Tidak Pernah Terbalik */
.ring-1 .orbit-icon-card { animation: counterCW 36s linear infinite; }
.ring-2 .orbit-icon-card { animation: counterCCW 48s linear infinite; }
.ring-3 .orbit-icon-card { animation: counterCW 64s linear infinite; }
.ring-4 .orbit-icon-card { animation: counterCCW 78s linear infinite; }

.orbit-icon-card:hover {
    transform: scale(1.22);
    border-color: var(--nev-line-strong);
    box-shadow: 0 8px 24px rgb(var(--nev-shadow-rgb) / 0.162);
    z-index: 100;
}

.card-glow-red {
    border-color: var(--nev-line-strong);
    box-shadow: none;
}

.tech-svg { width: 22px; height: 22px; }
.tech-text { font-size: 11px; font-weight: 700; letter-spacing: .02em; color: var(--nev-muted); }
.tech-logo-wrap { display: inline-flex; align-items: center; color: var(--nev-muted); transition: color .25s ease; }
.tech-logo { height: 28px; width: auto; max-width: 32px; display: block; }
.orbit-icon-card:hover .tech-logo-wrap, .marquee-item:hover .tech-logo-wrap { color: var(--brand, var(--nev-ink)); }

/* Tooltip Tegak Lurus */
.icon-tooltip {
    position: absolute;
    bottom: -24px;
    left: 50%;
    transform: translateX(-50%);
    background: rgb(var(--nev-ink-rgb) / 0.114);
    border: 1px solid var(--nev-line-strong);
    color: var(--nev-ink);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 2px 8px;
    border-radius: 4px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
    box-shadow: 0 4px 12px rgb(var(--nev-shadow-rgb) / 0.144);
}
.orbit-icon-card:hover .icon-tooltip {
    opacity: 1;
}

/* Keyframes Perputaran Orbit & Lawan Putaran */
@keyframes orbitCW {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}
@keyframes counterCW {
    from { transform: rotate(0deg); }
    to { transform: rotate(-360deg); }
}

@keyframes orbitCCW {
    from { transform: translate(-50%, -50%) rotate(360deg); }
    to { transform: translate(-50%, -50%) rotate(0deg); }
}
@keyframes counterCCW {
    from { transform: rotate(-360deg); }
    to { transform: rotate(0deg); }
}

/* ==========================================================
   KONTEN TENGAH (DEAD CENTER, PROPORSIONAL & ELEGAN)
   ========================================================== */
.hero-center-box {
    position: relative;
    z-index: 10;
    max-width: 620px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

/* Headline Utama (Bold Biasa 700) */
.hero-main-title {
    font-size: clamp(2rem, 3.8vw, 2.9rem);
    font-weight: 700;
    line-height: 1.22;
    color: var(--nev-ink);
    letter-spacing: -0.5px;
    margin-bottom: 12px;
}

.hero-title-accent {
    color: var(--nev-accent);
    font-weight: 700;
    text-shadow: none;
}

/* Hashtag (Pure Putih) */
.hero-hashtag-white {
    font-size: clamp(1.05rem, 1.8vw, 1.25rem);
    font-weight: 600;
    color: var(--nev-ink) !important;
    -webkit-text-fill-color: var(--nev-ink) !important;
    background: none !important;
    letter-spacing: 0.8px;
    margin-bottom: 28px;
}

/* Baris Tombol */
.hero-badge { margin-bottom: 18px; }
.hero-badge span + span { margin-left: 2px; }

.hero-btn-row {
    display: flex;
    align-items: center;
    gap: 14px;
    justify-content: center;
    flex-wrap: wrap;
}

/* ==========================================================
   RESPONSIVE DESIGN (TABLET & MOBILE)
   ========================================================== */
@media (max-width: 991px) {
    .hero-orbit-section {
        padding: 75px 0 10px;
    }

    .orbit-stage {
        width: 660px;
        height: 660px;
    }

    .ring-1 { width: 320px; height: 320px; }
    .ring-2 { width: 460px; height: 460px; }
    .ring-3 { width: 590px; height: 590px; }
    .ring-4 { display: none; } /* Cincin ke-4 disembunyikan di tablet agar pas */

    .hero-main-title {
        font-size: 2.1rem;
    }
}

@media (max-width: 576px) {
    .hero-orbit-section {
        padding: 70px 0 10px;
        min-height: auto;
    }

    .orbit-stage {
        width: 340px;
        height: 340px;
        opacity: 0.55;
    }

    .ring-1 { width: 220px; height: 220px; }
    .ring-2 { width: 320px; height: 320px; }
    .ring-3, .ring-4 { display: none; }

    .orbit-icon-card {
        width: 34px;
        height: 34px;
    }

    .tech-svg { width: 17px; height: 17px; }
    .tech-logo { height: 20px; max-width: 22px; }

    .hero-main-title {
        font-size: 1.55rem;
        line-height: 1.24;
        margin-bottom: 10px;
    }

    .hero-hashtag-white {
        font-size: 1rem;
        margin-bottom: 22px;
    }

    .hero-btn-row {
        gap: 10px;
        width: 100%;
    }
}
</style>