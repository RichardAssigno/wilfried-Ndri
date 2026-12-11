<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\StorefrontHeader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontHeaderTest extends TestCase
{
    use RefreshDatabase;

    private function values(array $overrides = []): array
    {
        return array_replace(array_diff_key(StorefrontHeader::defaults(), array_flip(['hero_image', 'hero_video'])), ['site_name' => 'SOPHIS Officiel'], $overrides);
    }

    private function admin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Storage::fake('public');
    }

    public function test_header_management_is_reserved_for_administrators(): void
    {
        $this->get('/admin/en-tete')->assertRedirect('/login');
        $this->postJson('/admin/en-tete', ['values' => $this->values()])->assertUnauthorized();
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        $this->get('/admin/en-tete')->assertForbidden();
        $this->postJson('/admin/en-tete', ['values' => $this->values()])->assertForbidden();
        $this->assertDatabaseCount('settings', 0);
    }

    public function test_existing_hero_defaults_remain_available_and_general_settings_are_preserved(): void
    {
        Setting::create(['key' => 'address', 'value' => 'Yamoussoukro', 'type' => 'text']);
        Setting::create(['key' => 'short_description', 'value' => 'Description existante', 'type' => 'text']);
        $this->getJson('/api/settings')->assertOk()->assertJsonPath('hero_video', '/videos/sophis-hero.mp4')
            ->assertJsonPath('hero_media_type', 'video')->assertJsonPath('hero_eyebrow', 'Styliste-modéliste · Yamoussoukro')
            ->assertJsonPath('hero_description', 'Description existante');
        $this->admin();
        $this->postJson('/admin/en-tete', ['values' => $this->values(['hero_title' => 'Nouvelle collection', 'address' => 'Must not change', 'hero_video' => 'javascript:bad'])])
            ->assertOk()->assertJsonPath('message', 'En-tête de la vitrine enregistré.');
        $this->assertDatabaseHas('settings', ['key' => 'address', 'value' => 'Yamoussoukro']);
        $this->assertDatabaseMissing('settings', ['key' => 'hero_video']);
        $this->getJson('/api/settings')->assertJsonPath('hero_title', 'Nouvelle collection');
    }

    public function test_photo_and_video_can_be_uploaded_and_switched_without_losing_either(): void
    {
        $this->admin();
        $this->post('/admin/en-tete', ['values' => $this->values(['hero_media_type' => 'image']), 'hero_image' => UploadedFile::fake()->image('creation.webp')], ['Accept' => 'application/json'])->assertOk();
        $image = Setting::where('key', 'hero_image')->value('value');
        Storage::disk('public')->assertExists($image);
        $fixture = UploadedFile::fake()->createWithContent('film.mp4', hex2bin('000000206674797069736f6d0000020069736f6d69736f32617663316d7034310000b5546d6f6f760000006c6d766864000000000000000000000000000003e80000ed46000100000100000000000000000000000001000000000000000000000000000000010000000000000000000000000000400000000000000000000000'));
        $video = new UploadedFile($fixture->getPathname(), 'film.mp4', null, null, true);
        $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_video' => $video], ['Accept' => 'application/json'])->assertOk();
        $path = Setting::where('key', 'hero_video')->value('value');
        Storage::disk('public')->assertExists($path);
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type', 'video')->assertJsonPath('hero_video', '/media/'.$path)->assertJsonPath('hero_image', '/media/'.$image);
        $this->postJson('/admin/en-tete', ['values' => $this->values(['hero_media_type' => 'image'])])->assertOk();
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type', 'image');
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertExists($image);
    }

    public function test_replaced_assets_are_cleaned_only_when_no_setting_references_them(): void
    {
        $this->admin();
        Storage::disk('public')->put('settings/shared.png', 'old');
        foreach (['hero_image', 'logo', 'favicon'] as $key) Setting::create(['key' => $key, 'value' => 'settings/shared.png', 'type' => 'image']);
        $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_image' => UploadedFile::fake()->image('new.png')], ['Accept' => 'application/json'])->assertOk();
        Storage::disk('public')->assertExists('settings/shared.png');
        $this->postJson('/admin/en-tete', ['values' => $this->values(), 'remove_logo' => true])->assertOk();
        Storage::disk('public')->assertExists('settings/shared.png');
        $this->assertDatabaseHas('settings', ['key' => 'logo', 'value' => null]);
        $this->assertDatabaseHas('settings', ['key' => 'favicon', 'value' => null]);
    }

    public function test_unsafe_destinations_and_invalid_media_are_rejected_before_saving(): void
    {
        $this->admin();
        foreach (['javascript:alert(1)', '//evil.test', '/\\evil.test', '/bad path', 'data:text/html,bad', "https://example.com\n/bad"] as $url) {
            $this->postJson('/admin/en-tete', ['values' => $this->values(['hero_primary_url' => $url])])->assertUnprocessable()->assertJsonValidationErrors('values.hero_primary_url');
        }
        $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_video' => UploadedFile::fake()->createWithContent('video.mp4', '<script>bad</script>')->mimeType('text/html')], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('hero_video');
        $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_image' => UploadedFile::fake()->createWithContent('photo.svg', '<svg></svg>')], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('hero_image');
        $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_video' => UploadedFile::fake()->create('large.mp4', 102401, 'video/mp4')], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('hero_video');
        $this->assertDatabaseCount('settings', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_failed_database_save_rolls_back_texts_and_uploaded_files(): void
    {
        $this->admin();
        Setting::create(['key' => 'site_name', 'value' => 'Original', 'type' => 'text']);
        $event = 'eloquent.saving: '.Setting::class;
        Event::listen($event, function (Setting $setting) {
            if ($setting->key === 'hero_image') throw new \RuntimeException('Simulated write failure');
        });
        try {
            $this->post('/admin/en-tete', ['values' => $this->values(), 'hero_image' => UploadedFile::fake()->image('new.png')], ['Accept' => 'application/json'])->assertServerError();
        } finally { Event::forget($event); }
        $this->assertDatabaseCount('settings', 1);
        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'Original']);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_public_videos_support_byte_ranges(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/header/range.mp4', '0123456789');
        $this->get('/media/settings/header/range.mp4', ['Range' => 'bytes=2-5'])
            ->assertStatus(206)->assertHeader('Content-Range', 'bytes 2-5/10')->assertHeader('Content-Length', '4');
    }

    public function test_admin_form_contains_all_editable_header_parts_and_ajax_upload_handler(): void
    {
        $this->admin();
        $response = $this->get('/admin/en-tete')->assertOk()->assertSee('data-header-form', false)
            ->assertSee('storefront-header.js')->assertSee('Enregistrer l’en-tête');
        foreach (array_diff(array_keys($this->values()), ['hero_media_type']) as $key) $response->assertSee('name="values['.$key.']"', false);
        $response->assertSee(route('admin.header-media.index'), false)->assertDontSee('name="values[hero_media_type]"', false)->assertSee('name="logo"', false);
        $this->get('/admin/dashboard')->assertOk()->assertSee(route('admin.storefront-header.edit'), false);
    }
}
