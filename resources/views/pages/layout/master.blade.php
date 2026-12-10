<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Rio Adi Setiono">
    <script>
    /* Tema: pilihan tersimpan > preferensi sistem. Dijalankan sebelum CSS agar tidak ada kedip putih. */
    (function () {
        var t = null;
        try { t = localStorage.getItem('nev-theme'); } catch (e) {}
        if (t !== 'dark' && t !== 'light') t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', t);
        document.documentElement.classList.add('js');
        document.documentElement.style.colorScheme = t;
    })();
    </script>
    <title>@yield('title', 'Network Evolution Laboratory') · NEV</title>
    <meta name="description" content="@yield('meta_description', 'Network Evolution Laboratory (NEV) — a research and learning community for networking, cyber security, and system administration at Telkom University Purwokerto.')">
    <meta name="theme-color" content="#ffffff" id="nevThemeColor">
    <meta property="og:title" content="@yield('title', 'Network Evolution Laboratory')">
    <meta property="og:description" content="@yield('meta_description', 'Network Evolution Laboratory — networking, cyber security & sysadmin.')">
    <meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
    <meta property="og:type" content="website">

    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/brand/favicon-64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">

    {{-- Hanya grid/utility Bootstrap yang dipakai; JS Bootstrap tidak dipakai di view mana pun --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Montserrat:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ===== NEV design tokens — light theme, mengikuti dashboard NEXMON ===== */
        :root {
            --nev-bg: #eceef1;
            --nev-surface: #f7f8fa;
            --nev-surface-2: #e6e9ed;
            --nev-paper: #e6e9ed;
            --nev-ink: #0a0b0d;
            --nev-ink-2: #3b3f46;
            --nev-muted: #5f6672;
            --nev-line: #dadde2;
            --nev-line-strong: #c3c8cf;
            --nev-accent: #ff3131;
            --nev-accent-text: #c81a1a; /* sedikit lebih gelap dari brand #D91E1E agar teks merah tetap AA (>=4.5) di atas bg abu terang */
            --nev-accent-strong: #d91e1e;
            --nev-accent-soft: rgba(255, 49, 49, 0.08);
            --nev-ink-rgb: 10 11 13;      /* ink untuk tint/garis transparan */
            --nev-shadow-rgb: 10 11 13;   /* warna bayangan */
            --nev-dark: #0b0b0d;
            --nev-radius: 10px;
            --nev-shadow: 0 1px 2px rgb(var(--nev-ink-rgb) / 0.04), 0 4px 16px rgb(var(--nev-ink-rgb) / 0.05);
            --nev-font: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --nev-display: 'Archivo Black', 'Montserrat', Impact, sans-serif;
            --nev-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            color-scheme: light;
        }

        /* ===== Dark mode ===== */
        [data-theme="dark"] {
            --nev-bg: #0a0b0d;
            --nev-surface: #141619;
            --nev-surface-2: #1c1f24;
            --nev-ink: #e6e8eb;
            --nev-ink-2: #c4c9d0;
            --nev-muted: #8b93a1;
            --nev-line: #262a31;
            --nev-line-strong: #343a43;
            --nev-accent: #ff3131;
            --nev-accent-text: #ff5a5e;
            --nev-accent-strong: #d91e1e;
            --nev-paper: #101114;
            --nev-accent-soft: rgba(255, 49, 49, 0.14);
            --nev-ink-rgb: 230 232 235;
            --nev-shadow-rgb: 0 0 0;
            --nev-shadow: 0 1px 2px rgba(0, 0, 0, 0.4), 0 4px 16px rgba(0, 0, 0, 0.35);
            color-scheme: dark;
        }
        .logo-dark { display: none !important; }
        [data-theme="dark"] .logo-dark { display: inline-block !important; }
        [data-theme="dark"] .logo-light { display: none !important; }
        picture.logo-dark { display: none !important; }
        [data-theme="dark"] picture.logo-dark { display: inline !important; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 76px;
            overflow-x: hidden;
            width: 100%;
        }

        section { position: relative; height: auto; }
        #footer { min-height: auto; }

        body {
            margin: 0;
            padding: 0;
            background: var(--nev-bg) !important;
            color: var(--nev-ink) !important;
            min-height: 100%;
            overflow-x: hidden;
            width: 100%;
            font-family: var(--nev-font);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        a { color: inherit; }
        ::selection { background: var(--nev-surface-2); color: var(--nev-ink); }
        :focus-visible { outline: 2px solid var(--nev-accent); outline-offset: 2px; }

        /* Motif jaringan halus (garis abu + node merah) seperti latar dashboard */
        .cyber-grid-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(rgb(var(--nev-ink-rgb) / 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgb(var(--nev-ink-rgb) / 0.035) 1px, transparent 1px) !important;
            background-size: 48px 48px !important;
        }


        /* ===== Transisi keluar ke Medium (overlay singkat, lihat script di bawah) ===== */
        .nev-xfade {
            position: fixed; inset: 0; z-index: 99999;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px;
            background: color-mix(in srgb, var(--nev-bg) 92%, transparent);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            opacity: 0; pointer-events: none; transition: opacity .18s ease;
        }
        .nev-xfade[hidden] { display: none; }
        .nev-xfade.show { opacity: 1; pointer-events: auto; cursor: pointer; }
        .nev-xfade img { width: 56px; height: 56px; object-fit: contain; }
        .nev-xfade-text { font: 500 12px/1 'IBM Plex Mono', monospace; letter-spacing: .14em; text-transform: uppercase; color: var(--nev-muted); }
        .nev-xfade-bar { width: min(220px, 60vw); height: 2px; background: var(--nev-line); border-radius: 2px; overflow: hidden; }
        .nev-xfade-bar i { display: block; height: 100%; width: 100%; background: var(--nev-accent); transform: scaleX(0); transform-origin: left; }
        .nev-xfade.show .nev-xfade-bar i { transform: scaleX(1); transition: transform .6s linear; }


        /* ===== Judul dua warna (BRAND.md): kata kunci merah, wipe kiri->kanan sekali saat masuk viewport ===== */
        .nev-wipe { color: var(--nev-accent); display: inline-block; }
        .js .nev-wipe:not(.in) { clip-path: inset(-0.1em 100% -0.1em 0); }
        .js .nev-wipe { transition: clip-path 360ms cubic-bezier(.2, .8, .2, 1); }
        @media (prefers-reduced-motion: reduce) { .js .nev-wipe:not(.in) { clip-path: none; } .js .nev-wipe { transition: none; } }


        /* ===== Komponen bersama (light & dark lewat token --nev-*) ===== */
        .nev-tag {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px; border: 1px solid var(--nev-line); border-radius: 4px;
            background: var(--nev-surface-2); color: var(--nev-ink-2);
            font: 500 12px/1.5 var(--nev-font); letter-spacing: 0; text-transform: none; white-space: nowrap;
            text-decoration: none; box-shadow: none;
        }
        a.nev-tag:hover, button.nev-tag:hover { border-color: var(--nev-line-strong); color: var(--nev-ink); }

        .nev-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            height: 38px; padding: 0 16px; border: 1px solid transparent; border-radius: 6px;
            font: 600 14px/1 var(--nev-font); letter-spacing: 0; text-transform: none; text-decoration: none; white-space: nowrap;
            cursor: pointer; box-shadow: none; transform: none;
            transition: border-color .24s ease, color .24s ease;
        }
        .nev-btn:focus-visible { outline: 2px solid var(--nev-accent); outline-offset: 2px; }
        .nev-btn-primary { background: var(--nev-ink); border-color: var(--nev-ink); color: var(--nev-bg); }
                .nev-btn-secondary { background: transparent; border-color: var(--nev-line-strong); color: var(--nev-ink); }
                .nev-btn-secondary.is-active, .nev-btn-secondary.active, .nev-btn-secondary[aria-pressed="true"] { background: var(--nev-ink); border-color: var(--nev-ink); color: var(--nev-bg); }
        .nev-btn-accent { background: var(--nev-accent); border-color: var(--nev-line-strong); color: #fff; }
                .nev-btn-sm { height: 32px; padding: 0 12px; font-size: 13px; }
        /* Target sentuh mobile: minimal 40-44px */
        @media (max-width: 768px) {
            .nev-btn { height: auto; min-height: 44px; }
            .nev-btn-sm { height: auto; min-height: 40px; padding: 0 14px; }
        }

        /* ===== Interaksi tombol (BRAND.md): blok merah menyapu kiri -> kanan, teks jadi putih ===== */
        .nev-btn { position: relative; overflow: hidden; isolation: isolate; }
        .nev-btn::before {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background: var(--nev-accent);
            transform: scaleX(0); transform-origin: left;
            transition: transform 240ms cubic-bezier(.2, .8, .2, 1);
        }
        .nev-btn:is(:hover, :focus-visible) { color: #fff; border-color: var(--nev-accent); }
        .nev-btn:is(:hover, :focus-visible)::before { transform: scaleX(1); }
        .nev-btn:active::before { background: #d91e1e; }
        .nev-btn:active { border-color: #d91e1e; }
        .nev-btn-accent::before { background: #d91e1e; }
        .nev-btn-accent:is(:hover, :focus-visible) { border-color: #d91e1e; }
        .nev-btn-accent:active::before { background: #a81515; }

        /* Link teks: garis bawah merah tumbuh dari kiri */
        .nev-link {
            color: var(--nev-ink); text-decoration: none;
            background: linear-gradient(var(--nev-accent-text), var(--nev-accent-text)) 0 100% / 0% 2px no-repeat;
            transition: background-size 240ms cubic-bezier(.2, .8, .2, 1);
            padding-bottom: 2px;
        }
        .nev-link:is(:hover, :focus-visible), a:hover > .nev-link, a:focus-visible > .nev-link { background-size: 100% 2px; }
        .nev-link:focus-visible { outline: 2px solid var(--nev-accent); outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) {
            .nev-btn::before, .nev-link { transition: none !important; }
        }

        .nev-card {
            background: var(--nev-surface); border: 1px solid var(--nev-line); border-radius: 8px;
            padding: 20px 24px; box-shadow: none; transform: none;
            transition: border-color .15s ease;
        }
        .nev-card:hover { border-color: var(--nev-line-strong); transform: none; box-shadow: none; }

        .nev-num { font: 500 12px/1 var(--nev-font); font-variant-numeric: tabular-nums; letter-spacing: 0; color: var(--nev-muted); }

        /* ===== Scroll reveal (data-reveal): fade + naik 12px, 400ms, sekali. Tanpa JS tetap terlihat (.js-gated). ===== */
        .js [data-reveal]:not(.in) { opacity: 0; transform: translateY(12px); }
        .js [data-reveal] { transition: opacity 400ms ease-out, transform 400ms ease-out; transition-delay: var(--reveal-delay, 0ms); }

        /* ===== Zoom gambar saat hover: 1.03 di dalam frame overflow hidden, 250ms ===== */
        .nev-zoom { overflow: hidden; }
        .nev-zoom img { transition: transform 250ms ease-out; }
        a:hover .nev-zoom img, a:focus-visible .nev-zoom img, .nev-zoom:hover img, a.nev-zoom:hover img, a.nev-zoom:focus-visible img { transform: scale(1.03); }

        @media (prefers-reduced-motion: reduce) {
            .js [data-reveal]:not(.in) { opacity: 1; transform: none; }
            .js [data-reveal] { transition: none; }
            .nev-zoom img { transition: none; }
            a:hover .nev-zoom img, .nev-zoom:hover img, a.nev-zoom:hover img { transform: none; }
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
    </style>

    @stack('styles')
    <style>
        /* Judul section/hero: Archivo Black uppercase (BRAND.md). Dimuat setelah CSS halaman agar menang. */
        html .heading,
        html .hero-title,
        html .section-title,
        html .nev-modules-title,
        html .join-title,
        html .timeline-title,
        html .org-title,
        html .identitas-main-title,
        html .banner-news-text,
        html .agenda-main-title,
        html .pub-page-title,
        html .vm-title,
        html .hero-main-title,
        html .division-title,
        html .pub-year-title,
        html .nev-display {
            font-family: var(--nev-display);
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.01em;
        }
    </style>
  </head>

  <body>
    @include('pages.layout.navbar')

    @yield('content')

    <div class="nev-xfade" id="nevXfade" role="status" aria-live="polite" hidden>
        <img class="logo-light" src="{{ asset('images/brand/nev-mark.png') }}" alt="" width="56" height="56">
        <img class="logo-dark" src="{{ asset('images/brand/nev-mark-dark.png') }}" alt="" width="56" height="56">
        <div class="nev-xfade-bar"><i></i></div>
        <div class="nev-xfade-text">Opening Medium repository</div>
    </div>
    <script>
    (function () {
        var ov = document.getElementById('nevXfade'), timer = null, url = null;
        if (!ov) return;
        function go() {
            if (!url) return;
            clearTimeout(timer); timer = null;
            var u = url; url = null;
            ov.classList.remove('show');
            var w = window.open(u, '_blank', 'noopener');
            if (!w) location.href = u; // popup diblokir: buka di tab ini
            setTimeout(function () { ov.hidden = true; }, 200);
        }
        document.addEventListener('click', function (e) {
            if (url) { e.preventDefault(); go(); return; }          // klik saat overlay: lewati
            var a = e.target.closest && e.target.closest('a[data-transition="medium"]');
            if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; // buka langsung
            e.preventDefault();
            url = a.href; ov.hidden = false;
            void ov.offsetWidth; ov.classList.add('show');
            timer = setTimeout(go, 600);
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && url) go(); });
        window.addEventListener('pageshow', function () { url = null; clearTimeout(timer); ov.classList.remove('show'); ov.hidden = true; });
    })();
    </script>

    <script>
    (function () {
        var root = document.documentElement, mq = window.matchMedia('(prefers-color-scheme: dark)');
        function stored() { try { var t = localStorage.getItem('nev-theme'); return (t === 'dark' || t === 'light') ? t : null; } catch (e) { return null; } }
        function hex(h) { return { r: parseInt(h.slice(1, 3), 16), g: parseInt(h.slice(3, 5), 16), b: parseInt(h.slice(5, 7), 16) }; }
        function apply(t) {
            root.setAttribute('data-theme', t); root.style.colorScheme = t;
            var m = document.getElementById('nevThemeColor'); if (m) m.setAttribute('content', t === 'dark' ? '#0a0b0d' : '#ffffff');
            document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
                b.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
                b.setAttribute('aria-label', t === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            });
            if (window.pJSDom && pJSDom[0]) { // garis particles mengikuti tema
                var p = pJSDom[0].pJS.particles; p.line_linked.color = t === 'dark' ? '#343a43' : '#c7ccd4';
                p.line_linked.color_rgb_line = hex(p.line_linked.color);
            }
        }
        apply(root.getAttribute('data-theme') || 'light');
        document.addEventListener('click', function (e) {
            var b = e.target.closest && e.target.closest('[data-theme-toggle]'); if (!b) return;
            var t = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('nev-theme', t); } catch (er) {}
            apply(t);
        });
        (mq.addEventListener ? mq.addEventListener.bind(mq, 'change') : mq.addListener.bind(mq))(function (e) { if (!stored()) apply(e.matches ? 'dark' : 'light'); });
        window.addEventListener('load', function () { apply(root.getAttribute('data-theme')); });
    })();
    </script>

    <script>
    /* Judul dua warna: kata merah di-wipe sekali saat masuk viewport */
    (function () {
        var els = document.querySelectorAll('.nev-wipe');
        if (!els.length) return;
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.querySelectorAll('.nev-wipe').forEach(function (w) { w.classList.add('in'); }); io.unobserve(en.target); } });
        }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });
        els.forEach(function (e) { io.observe(e.parentElement); });
    })();
    </script>

    <script>
    /* Scroll reveal: elemen [data-reveal] muncul sekali saat masuk viewport, stagger 60ms per elemen dalam satu gelombang */
    (function () {
        var els = document.querySelectorAll('[data-reveal]');
        if (!els.length) return;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function done(el) { el.classList.add('in'); }
        if (reduce || !('IntersectionObserver' in window)) { els.forEach(done); return; }
        var io = new IntersectionObserver(function (entries) {
            var i = 0;
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var el = en.target;
                el.style.setProperty('--reveal-delay', Math.min(i++, 8) * 60 + 'ms');
                done(el);
                io.unobserve(el);
                // setelah selesai, lepas transisi reveal agar tidak mengganggu hover kartu
                setTimeout(function () { el.removeAttribute('data-reveal'); el.style.removeProperty('--reveal-delay'); }, 400 + 8 * 60 + 80);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });
        els.forEach(function (e) { io.observe(e); });
    })();
    </script>

    @stack('scripts')
  </body>
</html>
