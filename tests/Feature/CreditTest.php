<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('footer memuat credit developer dan meta author di halaman publik', function () {
    foreach (['/', '/news', '/modules', '/publications'] as $url) {
        $this->get($url)->assertOk()
            ->assertSee('<meta name="author" content="Rio Adi Setiono">', false)
            ->assertSee('Developed by', false)
            ->assertSee('href="https://github.com/rioadiset" target="_blank" rel="noopener"', false);
    }
});
