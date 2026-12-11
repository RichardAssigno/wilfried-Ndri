<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Modele;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_admin_load_the_same_local_feedback_assets(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertSee('/admin-sgi/sweetalert2/sweetalert2.min.js', false)
            ->assertSee('/admin-sgi/feedback.js', false)
            ->assertSee('/admin-sgi/feedback.css', false);

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/categories')->assertOk()
            ->assertSee('/admin-sgi/sweetalert2/sweetalert2.min.js', false)
            ->assertSee('data-admin-feedback', false)
            ->assertDontSee('id="admin-confirm"', false);
    }

    public function test_login_validation_errors_reach_sweetalert_feedback(): void
    {
        $this->followingRedirects()->from('/admin/login')->post('/admin/login', [
            'email' => 'invalid@example.com', 'password' => 'incorrect',
        ])->assertOk()
            ->assertSee('Identifiants incorrects.')
            ->assertSee('data-errors="[', false);
    }

    public function test_category_status_actions_have_specific_confirmations_and_success_messages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['libelle' => 'Catégorie test', 'slug' => 'categorie-test', 'statut' => false]);
        $this->actingAs($admin)->get('/admin/categories')->assertOk()
            ->assertSee('data-confirm-title="Activer la catégorie"', false)
            ->assertSee('data-confirm-button="Oui, activer"', false)
            ->assertSee('sgi-status-action--enable', false);
        $this->assertFalse($category->fresh()->statut);

        $this->from('/admin/categories')->patch(route('admin.categories.toggle', $category))
            ->assertRedirect('/admin/categories')->assertSessionHas('success', 'Catégorie activée.');
        $this->assertTrue($category->fresh()->statut);
        $this->get('/admin/categories')->assertOk()
            ->assertSee('data-confirm-title="Désactiver la catégorie"', false)
            ->assertSee('data-confirm-button="Oui, désactiver"', false)
            ->assertSee('sgi-status-action--disable', false);

        $this->from('/admin/categories')->patch(route('admin.categories.toggle', $category))
            ->assertRedirect('/admin/categories')->assertSessionHas('success', 'Catégorie désactivée.');
        $this->assertFalse($category->fresh()->statut);
    }

    public function test_model_status_confirmation_uses_the_model_name_and_index_has_no_filter_form(): void
    {
        $this->seed();
        $admin = User::where('is_admin', true)->firstOrFail();
        $modele = Modele::firstOrFail();
        $modele->update(['statut' => false]);

        $this->actingAs($admin)->get('/admin/modeles')->assertOk()
            ->assertDontSee('class="sgi-filters"', false)
            ->assertDontSee('Filtrer par categorie')
            ->assertDontSee('Filtrer par statut')
            ->assertSee('id="datatable-modeles"', false)
            ->assertSee('data-confirm-title="Activer le modèle"', false)
            ->assertSee('le modèle « '.$modele->nom.' » ?')
            ->assertSee('sgi-status-action--enable', false);
        $this->assertFalse($modele->fresh()->statut);

        $this->from('/admin/modeles')->patch(route('admin.modeles.toggle', $modele))
            ->assertRedirect('/admin/modeles')->assertSessionHas('success', 'Modèle activé.');
        $this->assertTrue($modele->fresh()->statut);
    }
}
