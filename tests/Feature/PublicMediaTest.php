<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMediaTest extends TestCase
{
    public function test_public_media_route_serves_a_file_without_a_storage_symlink(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/logo.png', 'logo-content');

        $response = $this->get('/media/settings/logo.png')->assertOk();

        $this->assertSame('logo-content', $response->streamedContent());

        $cacheControl = $response->headers->get('Cache-Control');

        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=31536000', $cacheControl);
        $this->assertStringContainsString('immutable', $cacheControl);
    }

    public function test_public_media_route_returns_not_found_for_an_unknown_file(): void
    {
        Storage::fake('public');

        $this->get('/media/settings/missing.png')->assertNotFound();
    }
}
