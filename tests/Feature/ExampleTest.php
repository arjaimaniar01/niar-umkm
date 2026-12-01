<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_static_pages_have_page_specific_titles(): void
    {
        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('<title>Tentang UMKM Web Kita</title>', false);

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('<title>Layanan Pembuatan Website dan Solusi Digital</title>', false);

        $this->get('/harga')
            ->assertOk()
            ->assertSee('<title>Harga Jasa Pembuatan Website</title>', false);

        $this->get('/portfolio')
            ->assertOk()
            ->assertSee('<title>Portofolio Website dan Solusi Digital UMKM</title>', false);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('<title>Artikel dan Insight untuk Bisnis</title>', false);
    }
}
