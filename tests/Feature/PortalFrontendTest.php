<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Politeknik Pariwisata');
        $response->assertSee('Paket Wisata Edukasi');
    }

    public function test_profil_page_renders_successfully(): void
    {
        $response = $this->get(route('profil'));

        $response->assertStatus(200);
        $response->assertSee('Visi & Misi');
        $response->assertSee('Nilai Dasar Insan Poltekpar');
    }

    public function test_wisata_edukasi_index_renders_successfully(): void
    {
        $response = $this->get(route('wisata.index'));

        $response->assertStatus(200);
        $response->assertSee('Paket Wisata Edukasi');
        $response->assertSee('Galeri Wisata Edukasi');
    }

    public function test_detail_paket_renders_successfully_for_valid_slug(): void
    {
        $response = $this->get(route('wisata.show', 'jelajah-dapur-rempah-pastry-nusantara'));

        $response->assertStatus(200);
        $response->assertSee('Jelajah Dapur Rempah & Pastry Nusantara');
        $response->assertSee('Rencana Kegiatan (Itinerary)');
    }

    public function test_detail_paket_returns_404_for_unknown_slug(): void
    {
        $response = $this->get(route('wisata.show', 'paket-tidak-ditemukan'));

        $response->assertStatus(404);
    }
}
