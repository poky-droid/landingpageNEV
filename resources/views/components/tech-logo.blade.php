@props(['slug', 'color' => null])
@php
    // SVG resmi dari simple-icons (CC0), disalin ke public/images/tech/. Disisipkan inline agar bisa
    // monokrom (currentColor) lalu berubah ke warna brand saat hover.
    $file = public_path('images/tech/'.$slug.'.svg');
    $svg = is_file($file) ? file_get_contents($file) : '';
    $svg = preg_replace('#<title>.*?</title>#', '', $svg);
    $svg = preg_replace('#^<svg #', '<svg class="tech-logo" fill="currentColor" aria-hidden="true" focusable="false" ', $svg, 1);
@endphp
<span class="tech-logo-wrap" @if($color) style="--brand: {{ $color }}" @endif>{!! $svg !!}</span>
