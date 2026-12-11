<?php

namespace Tests\Feature;

use App\Models\Styliste;
use App\Models\User;
use Database\Seeders\InitialStylisteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StylisteModuleTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'nom' => 'Créatrice de test',
            'fonction' => 'Styliste-modéliste',
            'presentation' => 'Une signature contemporaine.',
            'histoire' => "Un parcours de création.\n\nUne attention portée à la coupe.",
            'specialites' => "Sur mesure\nCérémonie",
            'ordre' => 0,
            'statut' => true,
        ], $overrides);
    }

    public function test_only_administrators_can_manage_profiles(): void
    {
        $this->get('/admin/stylistes')->assertRedirect('/login');
        $this->postJson('/admin/stylistes', $this->payload())->assertUnauthorized();
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->postJson('/admin/stylistes', $this->payload())->assertForbidden();
        $this->get('/admin/stylistes')->assertForbidden();
        $this->assertDatabaseCount('stylistes', 0);
    }

    public function test_multiple_profiles_can_be_created_edited_toggled_and_deleted_through_ajax(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->postJson('/admin/stylistes', $this->payload())->assertOk()
            ->assertJsonPath('message', 'Styliste ajouté.')->assertJsonPath('redirect', route('admin.stylistes.index'));
        $this->postJson('/admin/stylistes', $this->payload(['nom' => 'Deuxième créateur', 'ordre' => 2]))->assertOk();
        $this->assertDatabaseCount('stylistes', 2);
        $profile = Styliste::where('nom', 'Créatrice de test')->firstOrFail();

        $this->putJson(route('admin.stylistes.update', $profile), $this->payload(['nom' => 'Nom modifié', 'ordre' => 5]))
            ->assertOk()->assertJsonPath('message', 'Profil du styliste mis à jour.');
        $this->assertSame('Nom modifié', $profile->fresh()->nom);
        $this->assertSame(5, $profile->fresh()->ordre);
        $this->from('/admin/stylistes')->patchJson(route('admin.stylistes.toggle', $profile))
            ->assertOk()->assertJsonPath('message', 'Styliste désactivé.');
        $this->assertFalse($profile->fresh()->statut);
        $this->patchJson(route('admin.stylistes.toggle', $profile))->assertOk()->assertJsonPath('message', 'Styliste activé.');
        $this->assertTrue($profile->fresh()->statut);
        $this->from('/admin/stylistes')->deleteJson(route('admin.stylistes.destroy', $profile))
            ->assertOk()->assertJsonPath('message', 'Styliste supprimé.');
        $this->assertSoftDeleted($profile);
    }

    public function test_unchecked_publication_keeps_a_profile_off_the_storefront(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $payload = $this->payload();
        unset($payload['statut']);
        $this->postJson('/admin/stylistes', $payload)->assertOk();
        $this->assertFalse(Styliste::firstOrFail()->statut);
        $this->getJson('/api/stylistes')->assertOk()->assertExactJson([]);
    }

    public function test_public_api_returns_only_active_non_deleted_profiles_in_display_order(): void
    {
        $late = Styliste::create($this->payload(['nom' => 'Après', 'ordre' => 9]));
        $first = Styliste::create($this->payload(['nom' => 'Avant', 'ordre' => 1, 'photo' => 'stylistes/portrait avec espace.jpg']));
        Styliste::create($this->payload(['nom' => 'Masqué', 'statut' => false]));
        $deleted = Styliste::create($this->payload(['nom' => 'Supprimé']));
        $deleted->delete();
        $response = $this->getJson('/api/stylistes')->assertOk()->assertJsonCount(2)
            ->assertJsonPath('0.id', $first->id)->assertJsonPath('1.id', $late->id)
            ->assertJsonPath('0.photo', '/media/stylistes/portrait%20avec%20espace.jpg');
        $this->assertArrayNotHasKey('deleted_at', $response->json('0'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_invalid_fields_and_unsafe_public_links_are_rejected_before_saving(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->postJson('/admin/stylistes', [])->assertUnprocessable()->assertJsonValidationErrors(['nom', 'histoire', 'ordre']);
        $this->postJson('/admin/stylistes', $this->payload([
            'instagram' => 'javascript:alert(1)', 'site_web' => 'data:text/html,invalid', 'ordre' => -1,
        ]))->assertUnprocessable()->assertJsonValidationErrors(['instagram', 'site_web', 'ordre']);
        $this->postJson('/admin/stylistes', $this->payload(['photo' => UploadedFile::fake()->create('portrait.svg', 1, 'image/svg+xml')]))
            ->assertUnprocessable()->assertJsonValidationErrors('photo');
        $this->assertDatabaseCount('stylistes', 0);
    }

    public function test_portraits_are_stored_replaced_and_removed_without_leaving_a_broken_reference(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->postJson('/admin/stylistes', $this->payload(['photo' => UploadedFile::fake()->image('portrait.jpg')]))->assertOk();
        $profile = Styliste::firstOrFail();
        $old = $profile->photo;
        Storage::disk('public')->assertExists($old);

        $this->putJson(route('admin.stylistes.update', $profile), $this->payload(['photo' => UploadedFile::fake()->image('nouveau.png')]))->assertOk();
        $new = $profile->fresh()->photo;
        $this->assertNotSame($old, $new);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
        $this->putJson(route('admin.stylistes.update', $profile), $this->payload(['retirer_photo' => true]))->assertOk();
        $this->assertNull($profile->fresh()->photo);
        Storage::disk('public')->assertMissing($new);
    }

    public function test_soft_deleted_profiles_and_portraits_remain_recoverable_and_cannot_be_published(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('stylistes/recoverable.jpg', 'image');
        $profile = Styliste::create($this->payload(['photo' => 'stylistes/recoverable.jpg']));
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->deleteJson(route('admin.stylistes.destroy', $profile))->assertOk();
        Storage::disk('public')->assertExists('stylistes/recoverable.jpg');
        $this->getJson('/api/stylistes')->assertExactJson([]);
        $this->patchJson(route('admin.stylistes.toggle', $profile))->assertNotFound();
        $this->get(route('admin.stylistes.edit', $profile))->assertNotFound();
    }

    public function test_initial_profile_is_editable_and_never_overwrites_later_changes_or_deletions(): void
    {
        $this->seed(InitialStylisteSeeder::class);
        $profile = Styliste::firstOrFail();
        $this->assertSame('Wilfried N’Dri', $profile->nom);
        $this->assertTrue($profile->statut);
        $profile->update(['nom' => 'Nom personnalisé', 'histoire' => 'Biographie personnalisée.']);
        $this->seed(InitialStylisteSeeder::class);
        $this->assertDatabaseCount('stylistes', 1);
        $this->assertSame('Biographie personnalisée.', $profile->fresh()->histoire);
        $profile->delete();
        $this->seed(InitialStylisteSeeder::class);
        $this->assertSame(1, Styliste::withTrashed()->count());
        $this->assertSame(0, Styliste::count());
    }

    public function test_menu_and_forms_follow_the_existing_modal_and_ajax_conventions(): void
    {
        $profile = Styliste::create($this->payload());
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/admin/stylistes')->assertOk()->assertSee('id="datatable-stylistes"', false)
            ->assertSee('data-confirm-title="Désactiver le styliste"', false)
            ->assertSee('/admin-sgi/ajax-forms.js', false)->assertDontSee('class="alert', false);
        $this->get('/admin/dashboard')->assertOk()->assertSee(route('admin.stylistes.index'), false);
        foreach ([route('admin.stylistes.create'), route('admin.stylistes.edit', $profile)] as $url) {
            $this->get($url)->assertOk()->assertSee('id="admin-sidebar"', false);
            $this->get($url, ['X-Admin-Modal' => '1', 'X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk()->assertSee('data-admin-form', false)->assertSee('name="histoire"', false)
                ->assertSee('name="photo"', false)->assertDontSee('<script', false)->assertDontSee('id="admin-sidebar"', false);
        }
    }
}
