<?php

return [
    // Periode kepengurusan yang tampil di halaman Organisasi
    'periode' => env('NEV_PERIODE', '2026/2027'),

    // Lama cache (detik) untuk angka statistik di beranda
    'stats_ttl' => (int) env('NEV_STATS_TTL', 600),
];
