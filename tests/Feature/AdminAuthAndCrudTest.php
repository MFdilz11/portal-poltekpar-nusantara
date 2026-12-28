<?php

namespace Tests\Feature;

use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuthAndCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_register_route_is_disabled(): void
    {
        $this->get('/register')->assertStatus(404);
    }

    public function test_guest_is_redirected_to_login_when_visiting_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_non_admin_user_gets_403_on_admin_routes(): void
    {
        $user = User::where('email', 'pengguna@poltekparnusantara.ac.id')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_admin_can_login_view_dashboard_and_logout(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@poltekparnusantara.ac.id',
            'password' => env('ADMIN_DEMO_PASSWORD', 'Poltekpar2026!'),
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertStatus(200)->assertSee('Dashboard Ringkasan');

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_can_create_draft_and_published_tour_package(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@poltekparnusantara.ac.id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.paket.store'), [
            'title' => 'Paket Uji Draft Edukasi',
            'category' => 'kuliner',
            'summary' => 'Ringkasan paket uji.',
            'description_text' => 'Deskripsi lengkap paket uji.',
            'duration' => '1 Hari',
            'duration_short' => '1 Hari',
            'price' => 250000,
            'min_participants' => 15,
            'location' => 'Kampus Utama',
            'thumbnail_file' => UploadedFile::fake()->image('paket.jpg'),
        ])->assertRedirect(route('admin.paket.index'));

        $paket = TourPackage::where('title', 'Paket Uji Draft Edukasi')->firstOrFail();
        $this->assertFalse($paket->is_active);

        // Draft package must return 404 on public route
        $this->get(route('wisata.show', $paket->slug))->assertStatus(404);

        // Publish package
        $this->actingAs($admin)->put(route('admin.paket.update', $paket), [
            'title' => 'Paket Uji Tayang Edukasi',
            'category' => 'kuliner',
            'summary' => 'Ringkasan paket uji.',
            'description_text' => 'Deskripsi lengkap paket uji.',
            'duration' => '1 Hari',
            'duration_short' => '1 Hari',
            'price' => 250000,
            'min_participants' => 15,
            'location' => 'Kampus Utama',
            'is_active' => '1',
        ])->assertRedirect(route('admin.paket.index'));

        $paket->refresh();
        $this->assertTrue($paket->is_active);
        $this->get(route('wisata.show', $paket->slug))->assertStatus(200);
    }
}
