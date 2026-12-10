<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('hero beranda tidak lagi menampilkan chip "3 divisions · N members"', function () {
    $this->get('/')->assertOk()
        ->assertSee('Research Group', false)
        ->assertDontSee('hero-badge', false)
        ->assertDontSee('3 divisions');
});
