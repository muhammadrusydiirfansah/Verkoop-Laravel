<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    public function test_homepage_renders_the_verkoop_public_sections_and_assets(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewIs('pages.home')
            ->assertSee('id="banner"', false)
            ->assertSee('id="tentang"', false)
            ->assertSee('id="kategori"', false)
            ->assertSee('id="struktur"', false)
            ->assertSee('id="mitra"', false)
            ->assertSee('40+', false)
            ->assertSee('15+', false)
            ->assertSee(asset('assets/images/banner/Higenis_sehat.jpg'), false)
            ->assertSee(asset('assets/images/kategori/Kategori_Makanan_Berat.jpg'), false)
            ->assertSee(asset('assets/images/struktur/struktur1.png'), false)
            ->assertSee(route('products.index', ['category' => 'makanan-berat']), false)
            ->assertSee('https://wa.me/6285336199693', false);
    }
}
