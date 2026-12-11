<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAjaxFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_login_rejects_invalid_credentials_without_redirecting(): void
    {
        $this->postJson('/admin/login', ['email' => 'unknown@example.com', 'password' => 'wrong'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->assertGuest();
    }

    public function test_ajax_login_validates_fields_and_rejects_non_admin_accounts(): void
    {
        $this->postJson('/admin/login', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
        User::factory()->create(['email' => 'client@example.com', 'password' => Hash::make('password'), 'is_admin' => false]);
        $this->postJson('/admin/login', ['email' => 'client@example.com', 'password' => 'password'])
            ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Droits administrateur requis.');
        $this->assertGuest();
    }

    public function test_ajax_login_and_logout_return_json_destinations_and_rotate_the_session(): void
    {
        $admin = User::factory()->create(['password' => Hash::make('password'), 'is_admin' => true]);
        $this->withSession(['url.intended' => route('admin.profile.edit')])
            ->postJson('/admin/login', ['email' => $admin->email, 'password' => 'password', 'remember' => 1])
            ->assertOk()->assertJsonPath('redirect', route('admin.profile.edit'))
            ->assertJsonPath('message', 'Connexion réussie.')->assertSessionMissing('success');
        $this->assertAuthenticatedAs($admin);
        $token = session()->token();
        $this->postJson('/admin/logout')->assertOk()->assertJsonPath('redirect', route('admin.login'))
            ->assertJsonPath('message', 'Déconnexion réussie.');
        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
    }

    public function test_category_creation_validation_update_toggle_and_delete_return_json(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->postJson('/admin/categories', [])->assertUnprocessable()->assertJsonValidationErrors('libelle');
        $this->postJson('/admin/categories', ['libelle' => 'Collection AJAX', 'statut' => true])
            ->assertOk()->assertJsonPath('message', 'Catégorie créée.')
            ->assertJsonPath('redirect', route('admin.categories.index'))->assertSessionMissing('success');
        $item = Category::where('slug', 'collection-ajax')->firstOrFail();
        $this->postJson(route('admin.categories.update', $item), ['_method' => 'PUT', 'libelle' => 'Collection modifiée', 'statut' => true])
            ->assertOk()->assertJsonPath('message', 'Catégorie mise à jour.');
        $this->from('/admin/categories')->postJson(route('admin.categories.toggle', $item), ['_method' => 'PATCH'])
            ->assertOk()->assertJsonPath('message', 'Catégorie désactivée.');
        $this->assertFalse($item->fresh()->statut);
        $this->from('/admin/categories')->postJson(route('admin.categories.destroy', $item), ['_method' => 'DELETE'])
            ->assertOk()->assertJsonPath('message', 'Catégorie supprimée.');
        $this->assertSoftDeleted($item);
    }

    public function test_guests_and_non_admins_cannot_mutate_through_ajax(): void
    {
        $this->postJson('/admin/categories', ['libelle' => 'Interdit'])->assertUnauthorized();
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->postJson('/admin/categories', ['libelle' => 'Interdit'])->assertForbidden();
        $this->assertDatabaseMissing('categories', ['libelle' => 'Interdit']);
    }

    public function test_pages_share_sweetalert_and_no_longer_render_bootstrap_alerts(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('/admin-sgi/ajax-forms.js', false);
        $this->get('/')->assertOk()->assertSee('/admin-sgi/feedback.js', false)
            ->assertSee('/admin-sgi/sweetalert2/sweetalert2.min.css', false);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->withSession(['success' => 'Enregistré.'])->get('/admin/categories')->assertOk()
            ->assertSee('data-success="Enregistré."', false)->assertDontSee('class="alert', false);
        $this->get('/admin/settings')->assertOk()->assertDontSee('class="alert', false);
    }
}
