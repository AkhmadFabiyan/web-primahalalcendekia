<?php

namespace Tests\Feature;

use App\Filament\Pages\SystemPreference;
use App\Models\LandingPage;
use App\Models\User;
use App\Services\LandingPageContentService;
use App\Settings\SystemPreferenceSettings;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SystemPreferenceLandingContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_system_preference_uses_shield_permission_instead_of_role_name(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $authorized = User::factory()->create();
        $authorized->givePermissionTo('Manage:SystemPreference');

        $unauthorized = User::factory()->create();

        $this->actingAs($authorized)
            ->get('/dashboard/system-preference')
            ->assertOk()
            ->assertSee('Hero Landing Page')
            ->assertSee('Logo Klien')
            ->assertSee('Galeri Dokumentasi');

        $this->actingAs($unauthorized)
            ->get('/dashboard/system-preference')
            ->assertForbidden();
    }

    public function test_landing_media_can_be_saved_from_system_preference(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->givePermissionTo('Manage:SystemPreference');

        Livewire::actingAs($user)
            ->test(SystemPreference::class)
            ->fillForm([
                'app_name' => 'PHC System Baru',
                'timezone' => 'Asia/Jakarta',
                'language' => 'id',
                'date_format' => 'Y-m-d',
                'number_format' => 'id',
                'application_logo' => [UploadedFile::fake()->image('logo-phc.png')],
                'hero_image' => [UploadedFile::fake()->image('hero-baru.jpg', 1200, 800)],
                'client_logos' => [
                    UploadedFile::fake()->image('klien-satu.png'),
                    UploadedFile::fake()->image('klien-dua.png'),
                ],
                'gallery_images' => [
                    UploadedFile::fake()->image('kegiatan-satu.jpg'),
                    UploadedFile::fake()->image('kegiatan-dua.jpg'),
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified('Pengaturan berhasil disimpan');

        $page = LandingPage::current()->load('media');

        $this->assertCount(1, $page->getMedia('application-logo'));
        $this->assertCount(1, $page->getMedia('hero'));
        $this->assertCount(2, $page->getMedia('client-logos'));
        $this->assertCount(2, $page->getMedia('gallery'));
        $this->assertSame('PHC System Baru', app(SystemPreferenceSettings::class)->app_name);
        $this->assertFalse(Cache::has(LandingPageContentService::CACHE_KEY));
    }

    public function test_public_landing_uses_dashboard_media_and_keeps_certified_clients_automatic(): void
    {
        Storage::fake('public');
        $page = LandingPage::current();
        $page->addMedia(UploadedFile::fake()->image('logo-aplikasi-dashboard.png'))
            ->toMediaCollection('application-logo');
        $page->addMedia(UploadedFile::fake()->image('hero-dashboard.jpg'))
            ->toMediaCollection('hero');
        $page->addMedia(UploadedFile::fake()->image('logo-klien-dashboard.png'))
            ->toMediaCollection('client-logos');
        $page->addMedia(UploadedFile::fake()->image('galeri-dashboard.jpg'))
            ->toMediaCollection('gallery');

        $this->get('/')
            ->assertOk()
            ->assertSee('Raih Sertifikasi')
            ->assertSee('data-motion="fade-up"', false)
            ->assertDontSee('data-aos', false)
            ->assertSee('x-data="{ isScrolled: false, isMobileMenuOpen: false, activeSection:', false)
            ->assertSee('logo-aplikasi-dashboard.png')
            ->assertSee('hero-dashboard.jpg')
            ->assertSee('logo-klien-dashboard.png')
            ->assertSee('galeri-dashboard.jpg')
            ->assertDontSee('LOGO 1');

        $this->get('/klien')
            ->assertOk()
            ->assertSee('logo-aplikasi-dashboard.png')
            ->assertSee('hero-dashboard.jpg');
    }

    public function test_landing_content_is_cached_until_explicitly_invalidated(): void
    {
        Storage::fake('public');
        $page = LandingPage::current();
        $page->addMedia(UploadedFile::fake()->image('hero-pertama.jpg'))
            ->toMediaCollection('hero');

        $service = app(LandingPageContentService::class);
        $firstContent = $service->get();

        $this->assertTrue(Cache::has(LandingPageContentService::CACHE_KEY));

        $page->addMedia(UploadedFile::fake()->image('hero-kedua.jpg'))
            ->toMediaCollection('hero');

        $this->assertSame($firstContent, $service->get());

        $service->forget();

        $this->assertFalse(Cache::has(LandingPageContentService::CACHE_KEY));
        $this->assertStringContainsString('hero-kedua.jpg', $service->get()['hero_image_url']);
    }

    public function test_landing_fonts_are_bundled_locally(): void
    {
        $layout = file_get_contents(resource_path('views/layouts/landing-new.blade.php'));
        $stylesheet = file_get_contents(resource_path('css/landing-new.css'));

        $this->assertStringNotContainsString('fonts.googleapis.com', $layout);
        $this->assertStringNotContainsString('fonts.gstatic.com', $layout);
        $this->assertStringContainsString('@fontsource-variable/inter/wght.css', $stylesheet);
        $this->assertStringContainsString('@fontsource/poppins/latin-600.css', $stylesheet);
        $this->assertStringContainsString('@fontsource/poppins/latin-700.css', $stylesheet);
        $this->assertStringContainsString('@fontsource/poppins/latin-800.css', $stylesheet);
    }
}
