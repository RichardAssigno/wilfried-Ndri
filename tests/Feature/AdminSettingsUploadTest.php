<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\SettingController;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class AdminSettingsUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
        $this->actingAs(User::where('is_admin', true)->firstOrFail());
    }

    private function values(): array
    {
        return collect(SettingController::FIELDS)
            ->mapWithKeys(fn ($label, $key) => [$key => Setting::where('key', $key)->value('value')])->all();
    }

    public function test_logo_upload_returns_json_without_a_redirect_and_replaces_shared_branding(): void
    {
        Storage::disk('public')->put('settings/old.png', 'old logo');
        foreach (['logo', 'favicon'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => 'settings/old.png', 'type' => 'image']);
        }

        $response = $this->post(route('admin.settings.update'), [
            'values' => $this->values(), 'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json']);

        $response->assertOk()->assertJsonPath('message', 'Paramètres enregistrés.');
        $path = Setting::where('key', 'logo')->value('value');
        $this->assertSame($path, Setting::where('key', 'favicon')->value('value'));
        $response->assertJsonPath('images.logo', '/media/'.$path)
            ->assertJsonPath('images.favicon', '/media/'.$path);
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertMissing('settings/old.png');
    }

    public function test_failed_disk_write_returns_an_actionable_error_and_preserves_settings(): void
    {
        Setting::updateOrCreate(['key' => 'logo'], ['value' => 'settings/old.png', 'type' => 'image']);
        $values = $this->values();
        $previousName = $values['site_name'];
        $values['site_name'] = 'Name that must not be saved';
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('putFileAs')->once()->andReturn(false);
        Storage::shouldReceive('disk')->with('public')->andReturn($disk);

        $this->post(route('admin.settings.update'), [
            'values' => $values, 'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('logo');

        $this->assertSame($previousName, Setting::where('key', 'site_name')->value('value'));
        $this->assertSame('settings/old.png', Setting::where('key', 'logo')->value('value'));
    }

    public function test_database_failure_rolls_back_all_settings_and_cleans_new_uploads(): void
    {
        Storage::disk('public')->put('settings/old.png', 'old logo');
        foreach (['logo', 'favicon'] as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => 'settings/old.png', 'type' => 'image']);
        }
        $values = $this->values();
        $previousName = $values['site_name'];
        $values['site_name'] = 'Name that must roll back';
        $event = 'eloquent.saving: '.Setting::class;
        Event::listen($event, function (Setting $setting): void {
            if ($setting->key === 'favicon') {
                throw new \RuntimeException('Simulated database failure');
            }
        });
        try {
            $this->post(route('admin.settings.update'), [
                'values' => $values, 'logo' => UploadedFile::fake()->image('logo.png'),
            ], ['Accept' => 'application/json'])->assertServerError();
        } finally {
            Event::forget($event);
        }

        $this->assertSame($previousName, Setting::where('key', 'site_name')->value('value'));
        $this->assertSame('settings/old.png', Setting::where('key', 'logo')->value('value'));
        $this->assertSame(['settings/old.png'], Storage::disk('public')->allFiles('settings'));
    }

    public function test_oversized_logo_is_rejected_without_changing_the_brand(): void
    {
        $this->post(route('admin.settings.update'), [
            'values' => $this->values(), 'logo' => UploadedFile::fake()->image('large.png')->size(2049),
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('logo');
        $this->assertSame([], Storage::disk('public')->allFiles('settings'));
    }
}
