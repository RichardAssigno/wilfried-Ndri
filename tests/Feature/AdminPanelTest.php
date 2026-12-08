<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\SettingController;
use App\Models\Commande;
use App\Models\Modele;
use App\Models\Setting;
use App\Models\User;
use App\Support\PublicMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_and_admin_can_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['email' => 'admin@sophisofficiel.com', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_pages_render_without_a_vite_manifest(): void
    {
        app(\Illuminate\Foundation\Vite::class)
            ->useBuildDirectory('build-not-present-for-admin-test')
            ->useHotFile(__FILE__.'.hot');

        $stylesheet = asset('admin-sgi/admin.css');
        $this->get('/admin/login')->assertOk()->assertSee($stylesheet, false);

        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($stylesheet, false);
    }

    public function test_non_admin_user_is_forbidden(): void
    {
        $user = User::create(['name' => 'Client', 'email' => 'client@example.com', 'password' => Hash::make('password'), 'is_admin' => false]);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_pages_render_successfully(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);
        foreach (['/admin/dashboard', '/admin/categories', '/admin/modeles', '/admin/commandes', '/admin/contacts', '/admin/temoignages', '/admin/about-sections', '/admin/awards', '/admin/settings', '/admin/profile'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_modeles_index_shows_all_models_without_a_status_filter(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.modeles.index'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === Modele::count());
    }

    public function test_modeles_index_can_filter_inactive_models(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $inactive = Modele::query()->firstOrFail();
        $inactive->update(['statut' => false]);

        $this->actingAs($admin)->get(route('admin.modeles.index', ['statut' => '0']))
            ->assertOk()
            ->assertViewHas('items', function ($items) use ($inactive) {
                return $items->contains('id', $inactive->id)
                    && $items->every(fn (Modele $modele) => $modele->statut === false);
            });
    }

    public function test_commandes_index_supplies_all_rows_for_datatables_search_and_pagination(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        foreach (range(1, 11) as $index) {
            Commande::create([
                'nom' => "Client {$index}",
                'prenoms' => 'Test',
                'telephone' => "22501020304{$index}",
                'taille' => 'M',
                'quantite' => 1,
                'couleur' => 'Noir',
                'urgence' => $index % 2 === 0,
            ]);
        }

        $this->actingAs($admin)->get(route('admin.commandes.index'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 11)
            ->assertSee('Client 1')
            ->assertSee('Client 11')
            ->assertSee('data-admin-datatable', false)
            ->assertSee('dataTables.bootstrap4.js', false)
            ->assertDontSee('sgi-table-footer', false);

        // Old page/search query parameters must not truncate the browser dataset.
        $this->get(route('admin.commandes.index', ['page' => 2, 'q' => 'Client 11']))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 11)
            ->assertSee('data-initial-search="Client 11"', false);
    }

    public function test_commandes_index_can_filter_non_urgent_orders(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $nonUrgent = Commande::create([
            'nom' => 'Commande visible',
            'prenoms' => 'Client',
            'telephone' => '2250101010101',
            'taille' => 'L',
            'quantite' => 1,
            'couleur' => 'Bleu',
            'urgence' => false,
        ]);
        Commande::create([
            'nom' => 'Commande urgente',
            'prenoms' => 'Client',
            'telephone' => '2250202020202',
            'taille' => 'L',
            'quantite' => 1,
            'couleur' => 'Rouge',
            'urgence' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.commandes.index', ['urgence' => '0']))
            ->assertOk()
            ->assertViewHas('items', function ($items) use ($nonUrgent) {
                return $items->contains('id', $nonUrgent->id)
                    && $items->every(fn (Commande $commande) => $commande->urgence === false);
            });
    }

    public function test_all_admin_lists_supply_collections_to_datatables(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $routes = [
            'admin.categories.index',
            'admin.modeles.index',
            'admin.commandes.index',
            'admin.contacts.index',
            'admin.temoignages.index',
            'admin.about-sections.index',
            'admin.awards.index',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get(route($route))
                ->assertOk()
                ->assertViewHas('items', fn ($items) => $items instanceof \Illuminate\Database\Eloquent\Collection)
                ->assertSee('data-admin-datatable', false)
                ->assertSee('dataTables.bootstrap4.js', false)
                ->assertDontSee('sgi-table-footer', false);
        }
    }

    public function test_admin_layout_and_modal_forms_are_rendered(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)->get('/admin/categories')
            ->assertOk()
            ->assertSee('id="admin-sidebar"', false)
            ->assertSee('id="admin-modal"', false)
            ->assertSee('data-admin-modal', false);
        $this->actingAs($admin)->get('/admin/categories/create')
            ->assertOk()
            ->assertSee('data-admin-form', false)
            ->assertSee('data-modal-close', false);
    }

    public function test_admin_can_create_category(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)->post('/admin/categories', ['libelle' => 'Accessoires', 'statut' => 1])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['slug' => 'accessoires', 'statut' => 1]);
    }

    public function test_logo_update_is_shared_by_storefront_admin_and_favicon(): void
    {
        Storage::fake('public');
        $admin = User::where('is_admin', true)->firstOrFail();
        $values = collect(SettingController::FIELDS)
            ->mapWithKeys(fn ($label, $key) => [$key => Setting::where('key', $key)->value('value')])
            ->all();

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'values' => $values,
                'logo' => UploadedFile::fake()->image('nouveau-logo.png', 256, 256),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $logoPath = Setting::where('key', 'logo')->value('value');
        $faviconPath = Setting::where('key', 'favicon')->value('value');
        $logoUrl = PublicMedia::url($logoPath);

        $this->assertNotNull($logoPath);
        $this->assertSame($logoPath, $faviconPath);
        Storage::disk('public')->assertExists($logoPath);

        $this->getJson('/api/settings')
            ->assertOk()
            ->assertJsonPath('logo', $logoUrl)
            ->assertJsonPath('favicon', $logoUrl);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.$logoUrl.'"', false);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('src="'.$logoUrl.'"', false)
            ->assertSee('href="'.$logoUrl.'"', false);

        Auth::logout();

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('src="'.$logoUrl.'"', false)
            ->assertSee('href="'.$logoUrl.'"', false);
    }

    public function test_logo_update_rejects_an_unsupported_file(): void
    {
        Storage::fake('public');
        $admin = User::where('is_admin', true)->firstOrFail();
        $values = collect(SettingController::FIELDS)
            ->mapWithKeys(fn ($label, $key) => [$key => Setting::where('key', $key)->value('value')])
            ->all();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->post(route('admin.settings.update'), [
                'values' => $values,
                'logo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('logo');
    }

    public function test_cms_public_apis_only_return_active_content(): void
    {
        $this->getJson('/api/settings')->assertOk()->assertJsonPath('site_name', 'SOPHIS Officiel');
        $this->getJson('/api/temoignages')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/about-sections')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/awards')->assertOk()->assertJsonCount(1);
    }
}
