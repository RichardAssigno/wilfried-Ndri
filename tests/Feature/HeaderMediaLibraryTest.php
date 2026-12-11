<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\SettingController;
use App\Models\HeaderMedia;
use App\Models\Setting;
use App\Models\User;
use App\Support\StorefrontHeader;
use Database\Seeders\InitialHeaderMediaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeaderMediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Storage::fake('public');
        $this->seed(InitialHeaderMediaSeeder::class);
    }

    public function test_library_routes_require_an_administrator(): void
    {
        $this->get('/admin/en-tete/medias')->assertRedirect('/login');
        $this->postJson('/admin/en-tete/medias', [])->assertUnauthorized();
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        $this->get('/admin/en-tete/medias')->assertForbidden();
        $this->postJson('/admin/en-tete/medias', [])->assertForbidden();
        $media=HeaderMedia::create(['title'=>'Test','path'=>'/videos/sophis-hero.mp4','type'=>'video']);
        $this->patchJson(route('admin.header-media.activate',$media))->assertForbidden();
        $this->deleteJson(route('admin.header-media.destroy',$media))->assertForbidden();
    }

    public function test_uploads_accumulate_and_do_not_replace_the_active_media(): void
    {
        $this->admin();
        foreach (['Vitraux', 'Nouvelle création'] as $title) {
            $this->post('/admin/en-tete/medias', ['title' => $title, 'file' => UploadedFile::fake()->image('photo.jpg')], ['Accept'=>'application/json'])
                ->assertOk()->assertJsonPath('redirect', route('admin.header-media.index'));
        }
        $this->post('/admin/en-tete/medias', ['title'=>'Nouveau film', 'file'=>UploadedFile::fake()->create('film.mp4', 200, 'video/mp4')], ['Accept'=>'application/json'])->assertOk();
        $this->assertDatabaseCount('header_media', 5);
        $this->assertCount(3, Storage::disk('public')->allFiles('settings/header'));
        foreach (HeaderMedia::where('path', 'like', 'settings/header/%')->get() as $item) Storage::disk('public')->assertExists($item->path);
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type', 'video')->assertJsonPath('hero_video','/videos/sophis-hero.mp4');
    }

    public function test_activation_switches_between_existing_photos_and_videos_and_preserves_the_library(): void
    {
        $this->admin();
        $photo=HeaderMedia::create(['title'=>'Photo test','path'=>'settings/header/test.jpg','type'=>'image']);
        $video=HeaderMedia::where('type','video')->firstOrFail();
        $this->patchJson(route('admin.header-media.activate',$photo))->assertOk()->assertJsonPath('message','Média activé dans l’en-tête.');
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type','image')->assertJsonPath('hero_image','/media/settings/header/test.jpg');
        $this->assertCount(1, HeaderMedia::get()->filter(fn($item)=>$item->isActive(StorefrontHeader::values(Setting::publicValues()))));
        $this->patchJson(route('admin.header-media.activate',$video))->assertOk();
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type','video')->assertJsonPath('hero_video',$video->path)->assertJsonPath('hero_image','/media/settings/header/test.jpg');
        $this->patchJson(route('admin.header-media.activate',$photo))->assertOk();
        $this->assertDatabaseCount('header_media',3);
    }

    public function test_saving_texts_from_an_open_editor_does_not_revert_the_selected_media(): void
    {
        $this->admin();
        $this->get('/admin/en-tete')->assertOk()->assertDontSee('name="values[hero_media_type]"', false);
        $photo=HeaderMedia::where('type','image')->firstOrFail();
        $this->patchJson(route('admin.header-media.activate',$photo))->assertOk();
        $this->postJson('/admin/en-tete',['values'=>['site_name'=>'Sophis','hero_title'=>'Nouveau titre','hero_show_year'=>'1']])->assertOk();
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type','image')->assertJsonPath('hero_title','Nouveau titre');
    }

    public function test_active_media_cannot_be_deleted_and_removed_entries_are_not_reactivated(): void
    {
        $this->admin();
        $video=HeaderMedia::where('type','video')->firstOrFail();
        $this->deleteJson(route('admin.header-media.destroy',$video))->assertUnprocessable()->assertJsonValidationErrors('media');
        $photo=HeaderMedia::where('type','image')->firstOrFail();
        $this->deleteJson(route('admin.header-media.destroy',$photo))->assertOk();
        $this->assertSoftDeleted($photo);
        $this->patchJson(route('admin.header-media.activate',$photo))->assertNotFound();
        $this->seed(InitialHeaderMediaSeeder::class);
        $this->assertSoftDeleted($photo);
        $this->assertCount(1,HeaderMedia::all());
    }

    public function test_invalid_files_and_large_photos_are_rejected_without_creating_records(): void
    {
        $this->admin();
        foreach ([UploadedFile::fake()->image('large.jpg')->size(5121), UploadedFile::fake()->create('bad.svg',1,'image/svg+xml'), UploadedFile::fake()->create('fake.mp4',1,'text/html'), UploadedFile::fake()->create('large.mp4',102401,'video/mp4')] as $file) {
            $this->post('/admin/en-tete/medias',['title'=>'Test','file'=>$file],['Accept'=>'application/json'])->assertUnprocessable()->assertJsonValidationErrors('file');
        }
        $this->assertDatabaseCount('header_media',2);
        $this->assertSame([],Storage::disk('public')->allFiles());
        $this->postJson('/admin/en-tete/medias',['title'=>'Test','file'=>'not-a-file'])->assertUnprocessable()->assertJsonValidationErrors('file');
    }

    public function test_database_failure_removes_the_new_upload_and_keeps_the_active_video(): void
    {
        $this->admin();
        $event='eloquent.creating: '.HeaderMedia::class;
        Event::listen($event,fn()=>throw new \RuntimeException('Simulated database failure'));
        try {
            $this->post('/admin/en-tete/medias',['title'=>'Test','file'=>UploadedFile::fake()->image('new.png')],['Accept'=>'application/json'])->assertServerError();
        } finally { Event::forget($event); }
        $this->assertSame([],Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('header_media',2);
        $this->getJson('/api/settings')->assertJsonPath('hero_media_type','video');
    }

    public function test_general_settings_keep_the_previous_photo_available_in_the_library(): void
    {
        $this->admin();
        Storage::disk('public')->put('settings/old.png','old');
        Setting::create(['key'=>'hero_image','value'=>'settings/old.png','type'=>'image']);
        $values=collect(SettingController::FIELDS)->mapWithKeys(fn($label,$key)=>[$key=>$key==='site_name'?'Sophis':''])->all();
        $this->post('/admin/settings',['values'=>$values,'hero_image'=>UploadedFile::fake()->image('new.png')],['Accept'=>'application/json'])->assertOk();
        Storage::disk('public')->assertExists('settings/old.png');
        $this->assertDatabaseHas('header_media',['path'=>'settings/old.png']);
        $this->assertDatabaseHas('header_media',['path'=>Setting::where('key','hero_image')->value('value')]);
    }

    public function test_seed_is_idempotent_imports_existing_uploads_and_list_marks_one_active_media(): void
    {
        $this->admin();
        Storage::disk('public')->put('settings/header/existing.webm','video');
        $this->seed(InitialHeaderMediaSeeder::class);
        $this->seed(InitialHeaderMediaSeeder::class);
        $this->assertDatabaseCount('header_media',3);
        $this->get('/admin/en-tete/medias')->assertOk()->assertSee('data-header-library-form',false)
            ->assertSee('Actif dans l’en-tête')->assertSee('Activer')->assertSee('existing.webm');
        $this->get('/admin/dashboard')->assertSee(route('admin.header-media.index'),false);
    }
}
