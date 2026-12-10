<!-- ==========================================================
     FULL-WIDTH GLASSMORPHISM TECH LOGO MARQUEE SLIDER
     ========================================================== -->
<div class="tech-marquee-container">
    <div class="marquee-glass-strip">
        <div class="marquee-track">
            
            <!-- SET 1 (LOGO WARNA PUTIH RELEVAN DENGAN NEV) -->
            <div class="marquee-item">
                <x-tech-logo slug="cisco" color="#1BA0D7" />
                <span>Cisco</span>
            </div>

            <div class="marquee-item">
                
                <span>AWS</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="linux" color="#FCC624" />
                <span>Linux</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="docker" color="#6172FF" />
                <span>Docker</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="python" color="#3776AB" />
                <span>Python</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="cloudflare" color="#F38020" />
                <span>Cloudflare</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="mikrotik" />
                <span>MikroTik</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="pfsense" />
                <span>pfSense</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="wireshark" color="#1679A7" />
                <span>Wireshark</span>
            </div>

            <div class="marquee-item">
                
                <span>Nmap</span>
            </div>

            <div class="marquee-item">
                
                <span>AWS</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="linux" color="#FCC624" />
                <span>Linux</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="docker" color="#6172FF" />
                <span>Docker</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="python" color="#3776AB" />
                <span>Python</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="cloudflare" color="#F38020" />
                <span>Cloudflare</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="mikrotik" />
                <span>MikroTik</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="pfsense" />
                <span>pfSense</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="wireshark" color="#1679A7" />
                <span>Wireshark</span>
            </div>

            <div class="marquee-item">
                
                <span>Nmap</span>
            </div>

            <div class="marquee-item">
                <svg viewBox="0 0 24 24" class="mq-svg"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                <span>CyberSec</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="proxmox" color="#E57000" />
                <span>Proxmox</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="debian" color="#A81D33" />
                <span>Debian</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="ansible" color="#EE0000" />
                <span>Ansible</span>
            </div>

            <div class="marquee-item">
                <x-tech-logo slug="github" />
                <span>GitHub</span>
            </div>

        </div>
    </div>
</div>

<style>
/* ==========================================================
   FULL-WIDTH GLASSMORPHISM TECH MARQUEE SLIDER
   ========================================================== */
.tech-marquee-section {
    width: 100%;
    height: auto !important;
    min-height: 0 !important;
    position: relative;
    z-index: 10;
    overflow: hidden;
    background: transparent;
    margin: 0 !important;
    padding: 0 !important;
}

.tech-marquee-container {
    width: 100%;
    flex-shrink: 0;
    height: auto !important;
    min-height: 0 !important;
    position: relative;
    overflow: hidden;
    background: transparent;
    margin: 0 !important;
    padding: 0 !important;
}

.marquee-glass-strip {
    width: 100%;
    height: auto !important;
    padding: 16px 0;
    margin: 0 !important;
    background: var(--nev-surface);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-top: 1px solid var(--nev-line);
    border-bottom: 1px solid var(--nev-line);
    box-shadow: 0 8px 32px rgb(var(--nev-shadow-rgb) / 0.108);
    overflow: hidden;
    position: relative;
    
    /* Gradien halus pudar ujung kiri dan kanan sesuai referensi */
    mask-image: linear-gradient(90deg, transparent 0%, var(--nev-bg) 12%, var(--nev-bg) 88%, transparent 100%);
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, var(--nev-bg) 12%, var(--nev-bg) 88%, transparent 100%);
}

.marquee-track {
    display: flex;
    align-items: center;
    gap: 56px;
    width: max-content;
    animation: continuousMarquee 34s linear infinite;
}

/* Setiap item logo warna putih murni */
.marquee-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--nev-ink);
    letter-spacing: 0.6px;
    opacity: 0.88;
    transition: opacity 0.3s ease, transform 0.3s ease;
    user-select: none;
    cursor: default;
    white-space: nowrap;
}

.marquee-item:hover {
    opacity: 1;
    transform: translateY(-2px);
    text-shadow: none;
}

.mq-svg {
    width: 22px;
    height: 22px;
    fill: var(--nev-ink);
    flex-shrink: 0;
    transition: transform 0.3s ease;
}

.marquee-item:hover .mq-svg {
    transform: scale(1.15);
    filter: drop-shadow(0 0 8px rgb(var(--nev-shadow-rgb) / 0.051));
}

@keyframes continuousMarquee {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

@media (max-width: 768px) {
    .marquee-glass-strip {
        padding: 15px 0;
    }
    .marquee-track {
        gap: 36px;
        animation-duration: 24s;
    }
    .marquee-item {
        font-size: 0.9rem;
        gap: 8px;
    }
    .mq-svg {
        width: 18px;
        height: 18px;
    }
}
</style>
