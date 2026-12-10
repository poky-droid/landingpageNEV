
<nav class="navbar-custom" aria-label="Main menu">
    <a class="navbar-brand" href="{{ request()->is('/') ? '#home' : url('/#home') }}">
        <picture class="logo-light">
            <source srcset="{{ asset('images/brand/nev-mark.webp') }}" type="image/webp">
            <img src="{{ asset('images/brand/nev-mark.png') }}" alt="Logo Network Evolution (NEV)" width="44" height="30" decoding="async" fetchpriority="high">
        </picture>
        <picture class="logo-dark">
            <source srcset="{{ asset('images/brand/nev-mark-dark.webp') }}" type="image/webp">
            <img src="{{ asset('images/brand/nev-mark-dark.png') }}" alt="" width="44" height="30" decoding="async">
        </picture>
        <span class="logo-glow">NETWORK EVOLUTION</span>
    </a>

    <button class="custom-toggler" id="navToggler" type="button" aria-label="Open menu" aria-expanded="false"
        aria-controls="navMenu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>

    <div class="navbar-menu" id="navMenu">
        <ul class="navbar-nav">
            <li><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ request()->is('/') ? '#home' : url('/#home') }}">Home</a></li>
            <li><a class="nav-link {{ request()->is('news*') ? 'active' : '' }}" href="{{ url('/news') }}">News</a></li>
            <li><a class="nav-link {{ request()->is('modules*') || request()->is('modul*') ? 'active' : '' }}" href="{{ url('/modules') }}">Modules</a></li>
            <li><a class="nav-link {{ request()->is('publications*') ? 'active' : '' }}" href="{{ url('/publications') }}">Publications</a></li>
        </ul>

        <div class="nav-actions">
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false"><svg class="ic-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg><svg class="ic-moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></button>
            <a class="nev-btn {{ request()->is('join*') || request()->is('oprec*') ? 'nev-btn-secondary' : 'nev-btn-accent' }}" href="{{ url('/join') }}">Let's Join</a>
        </div>
    </div>
</nav>

<style>
    :root {
        --nav-h: 64px;
        /* tinggi pill */
        --nav-gap: 14px;
        /* jarak pill dari atas layar */
        --red: var(--nev-accent);
    }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: calc(var(--nav-h) + var(--nav-gap) + 12px);
    }

    /* ===== NAVBAR (PILL GLASS) ===== */
    .navbar-custom {
        position: fixed;
        top: var(--nav-gap);
        left: 16px;
        right: 16px;
        max-width: 1180px;
        margin: 0 auto;
        z-index: 1000;
        height: var(--nav-h);
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        /* logo | menu | tombol */
        align-items: center;
        padding: 0 12px 0 24px;
        background: transparent;
        /* kaca ada di ::before */
    }

    .navbar-custom::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        border-radius: 12px;
        background: linear-gradient(135deg,
                rgb(var(--nev-ink-rgb) / 0.07) 0%,
                rgb(var(--nev-ink-rgb) / 0.03) 50%,
                rgb(var(--nev-ink-rgb) / 0.045) 100%);
        -webkit-backdrop-filter: blur(18px) saturate(160%);
        backdrop-filter: blur(18px) saturate(160%);
        border: 1px solid var(--nev-line);
        box-shadow: inset 0 1px 0 rgb(var(--nev-shadow-rgb) / 0.017),
            /* sorotan di tepi atas */
            inset 0 -1px 0 rgb(var(--nev-shadow-rgb) / 0.002),
            0 10px 32px rgb(var(--nev-shadow-rgb) / 0.081);
        /* glow merah tipis */
    }

    /* ===== BRAND ===== */
    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        text-decoration: none;
        justify-self: start;
    }

    .logo-glow {
        font-size: 1rem;
        font-weight: bold;
        color: var(--nev-accent-text);
        text-shadow: none;
    }

    /* ===== MENU ===== */
    .navbar-menu {
        display: contents;
        /* menu dan tombol ikut jadi kolom tengah dan kanan di grid */
    }

    .navbar-nav {
        display: flex;
        flex-direction: row;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: clamp(8px, 1.4vw, 18px);
    }

    .navbar-nav li {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .navbar-custom .nav-link {
        color: var(--nev-muted);
        text-decoration: none;
        position: relative;
        display: block;
        padding: 8px 14px;
        font-size: 15px;
        transition: color 0.3s;
    }

    .navbar-custom .nav-link::after {
        content: "";
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 2px;
        height: 2px;
        background: var(--red);
        width: 0%;
        transition: width 0.3s;
    }

    .navbar-custom .nav-link:focus {
        color: var(--nev-muted);
    }

    /* menimpa warna biru fokus bawaan Bootstrap */
    .navbar-custom .nav-link:hover {
        color: var(--nev-ink);
    }

    .navbar-custom .nav-link:hover::after {
        width: calc(100% - 28px);
    }

    .navbar-custom .nav-link.active,
    .navbar-custom .nav-link.active:hover,
    .navbar-custom .nav-link.active:focus {
        color: var(--nev-accent-text);
        font-weight: 600;
    }

    .navbar-custom .nav-link.active::after {
        width: calc(100% - 28px);
    }

    /* ===== TOMBOL LET'S JOIN ===== */
    .nav-actions {
        display: flex;
        align-items: center;
        justify-self: end;
    }

    .theme-toggle {
        display: inline-flex; align-items: center; justify-content: center;
        width: 38px; height: 38px; margin-right: 8px; padding: 0;
        color: var(--nev-ink-2); background: transparent;
        border: 1px solid var(--nev-line); border-radius: 50%;
        cursor: pointer; transition: color .2s, border-color .2s, background .2s;
    }
    .theme-toggle:hover { color: var(--nev-accent-text); border-color: var(--nev-line-strong); }
    .theme-toggle .ic-moon { display: none; }
    [data-theme="dark"] .theme-toggle .ic-sun { display: none; }
    [data-theme="dark"] .theme-toggle .ic-moon { display: block; }

    /* ===== BURGER ===== */
    .custom-toggler {
        display: none;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 12px 8px;
        min-width: 44px; min-height: 44px;
        justify-self: end;
    }

    .bar {
        display: block;
        width: 25px;
        height: 3px;
        margin: 5px 0;
        background: var(--nev-ink);
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .custom-toggler.active .bar:nth-child(1) {
        transform: rotate(45deg) translate(5px, 8px);
    }

    .custom-toggler.active .bar:nth-child(2) {
        opacity: 0;
    }

    .custom-toggler.active .bar:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -8px);
    }

    .custom-toggler:hover .bar {
        background: var(--red);
    }

    /* ===== MOBILE ===== */
    @media (max-width: 768px) {
        :root {
            --nav-h: 56px;
            --nav-gap: 10px;
        }

        .navbar-custom {
            display: flex;
            justify-content: space-between;
            left: 12px;
            right: 12px;
            padding: 0 8px 0 16px;
        }

        .custom-toggler {
            display: block;
        }

        /* dropdown di bawah pill */
        .navbar-menu {
            display: block;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            max-height: calc(100vh - var(--nav-h) - var(--nav-gap) - 24px);
            overflow-y: auto;
            z-index: 999;
            padding: 20px 0 28px;
            background: var(--nev-surface);
            border: 1px solid var(--nev-line);
            border-radius: 12px;
            box-shadow:
                inset 0 1px 0 rgb(var(--nev-shadow-rgb) / 0.013),
                0 16px 40px rgb(var(--nev-shadow-rgb) / 0.09);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-14px);
            transition: transform 0.35s ease, opacity 0.35s ease, visibility 0.35s;
        }

        .navbar-menu.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .navbar-nav {
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .navbar-nav li {
            width: 100%;
            margin: 0;
            padding: 0 12px;
            list-style: none;
        }

        .navbar-custom .nav-link {
            font-size: 1.1rem;
            padding: 12px 16px;
            text-align: left;
            width: 100%;
        }

        .navbar-custom .nav-link::after {
            display: none;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 20px 0;
        }

        .theme-toggle { margin-right: 0; width: 46px; height: 46px; flex: none; }
        .nav-actions .nev-btn { flex: 1; height: 44px; }
    }

    @media (max-width: 360px) {
        .logo-glow {
            font-size: 0.85rem;
        }

        .navbar-brand img {
            width: 40px;
            height: auto;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggler = document.getElementById('navToggler');
        const menu = document.getElementById('navMenu');
        const links = document.querySelectorAll('.navbar-nav .nav-link');

        /* ===== BURGER MENU ===== */
        function setMenu(open) {
            toggler.classList.toggle('active', open);
            menu.classList.toggle('active', open);
            toggler.setAttribute('aria-expanded', open);
            toggler.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        }

        toggler.addEventListener('click', () => setMenu(!menu.classList.contains('active')));

        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !toggler.contains(e.target)) setMenu(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setMenu(false);
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 991) setMenu(false);
        });

        /* ===== LINK AKTIF ===== */
        function setActive(id) {
            links.forEach(l => {
                l.classList.toggle('active', l.getAttribute('href') === '#' + id);
            });
        }

        links.forEach(link => {
            link.addEventListener('click', () => {
                setMenu(false);
                const href = link.getAttribute('href');
                if (href.startsWith('#') && href.length > 1) setActive(href.slice(1));
            });
        });

        /* ===== SCROLL-SPY ===== */
        const sections = [...links]
            .map(l => l.getAttribute('href'))
            .filter(h => h.startsWith('#') && h.length > 1)
            .map(h => document.getElementById(h.slice(1)))
            .filter((s, i, arr) => s && arr.indexOf(s) === i); // buang yang tidak ada / duplikat

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) setActive(entry.target.id);
                });
            }, {
                rootMargin: '-40% 0px -55% 0px' // garis pantau di sekitar tengah layar
            });

            sections.forEach(s => observer.observe(s));
        }

        /* Section terakhir yang pendek: aktifkan saat mentok di bawah halaman */
        window.addEventListener('scroll', () => {
            const atBottom = window.innerHeight + window.scrollY >= document.body.scrollHeight - 2;
            if (atBottom && sections.length) setActive(sections[sections.length - 1].id);
        }, {
            passive: true
        });
    });
</script>