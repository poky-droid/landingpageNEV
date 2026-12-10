@extends('pages.layout.master')

@section('title', 'Modules')

@section('content')
@include('pages.layout.particles')

<!-- CYBER GRID OVERLAY -->
<div class="cyber-grid-overlay"></div>

<main class="modul-page-wrapper">
    @include('pages.modul.conten')
</main>

<!-- FOOTER -->
<section id="footer" class="footer-section">
    @include('pages.footer.conten')
</section>

@endsection

@push('styles')
<style>
/* Reset & Background Global */
body {
    min-height: 100vh;
    margin: 0;
    background-color: var(--nev-bg);
    background-image: 
        linear-gradient(to right, rgb(var(--nev-ink-rgb) / 0.033) 1px, transparent 1px),
        linear-gradient(to bottom, rgb(var(--nev-ink-rgb) / 0.033) 1px, transparent 1px);
    background-size: 66px 66px;
    background-attachment: fixed;
    color: var(--nev-ink);
    overflow-x: hidden;
    position: relative;
    font-family: var(--nev-font);
}

.cyber-grid-overlay {
    position: fixed;
    inset: 0;
    background-color: var(--nev-bg);
    background-image: 
        linear-gradient(to right, rgb(var(--nev-ink-rgb) / 0.033) 1px, transparent 1px),
        linear-gradient(to bottom, rgb(var(--nev-ink-rgb) / 0.033) 1px, transparent 1px);
    background-size: 66px 66px;
    pointer-events: none;
    z-index: 0;
}

.modul-page-wrapper {
    position: relative;
    z-index: 1;
    padding: 130px 20px 80px;
    min-height: 85vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 48px;
}

.footer-section {
    position: relative;
    z-index: 2;
    height: auto !important;
    min-height: 0 !important;
    padding: 0 !important;
}

@media (max-width: 768px) {
    .modul-page-wrapper {
        padding-top: 100px;
        padding-bottom: 50px;
    }
}
</style>
@endpush
