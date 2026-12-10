{{-- Background jaring (particles) halaman dalam: versi lebih sedikit & lebih pelan dari beranda. Nonaktif saat prefers-reduced-motion. --}}
<div id="particles-js" aria-hidden="true"></div>

@push('styles')
<style>
#particles-js { position: fixed; inset: 0; width: 100%; height: 100%; z-index: -1; pointer-events: none; }
@media (prefers-reduced-motion: reduce) { #particles-js { display: none; } }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var go = function () {
        if (typeof particlesJS === 'undefined') return false;
        particlesJS('particles-js', {
            particles: {
                number: { value: window.innerWidth < 768 ? 14 : 28, density: { enable: true, value_area: 900 } },
                color: { value: '#FF3131' },
                shape: { type: 'circle' },
                opacity: { value: 0.55, random: false },
                size: { value: 3, random: true },
                line_linked: { enable: true, distance: 150, color: (document.documentElement.dataset.theme === 'dark' ? '#343a43' : '#c7ccd4'), opacity: 0.4, width: 1 },
                move: { enable: true, speed: 0.45, direction: 'none', random: false, straight: false, out_mode: 'out', bounce: false }
            },
            interactivity: { detect_on: 'window', events: { onhover: { enable: false }, onclick: { enable: false }, resize: true } },
            retina_detect: true
        });
        return true;
    };
    if (!go()) { var n = 0, t = setInterval(function () { if (go() || ++n > 20) clearInterval(t); }, 150); }
});
</script>
@endpush
