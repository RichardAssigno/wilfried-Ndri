<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Modele;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModeleSlugTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->category = Category::create(['libelle' => 'Collection', 'slug' => 'collection', 'statut' => true]);
    }

    private function data(string $name = 'Robe Été'): array
    {
        return ['categories_id' => $this->category->id, 'nom' => $name, 'description' => 'Une création sur mesure.', 'statut' => 1];
    }

    private function createModel(): Modele
    {
        return Modele::create($this->data() + ['slug' => 'lien-existant', 'image_principale' => '/images/creation.jpg']);
    }

    public function test_creation_and_edit_forms_have_no_slug_input(): void
    {
        $this->get(route('admin.modeles.create'))->assertOk()->assertDontSee('name="slug"', false);
        $this->get(route('admin.modeles.edit', $this->createModel()))->assertOk()->assertDontSee('name="slug"', false);
    }

    public function test_slug_is_generated_without_client_input_and_deleted_models_reserve_their_slug(): void
    {
        $this->post(route('admin.modeles.store'), $this->data() + [
            'image_principale' => UploadedFile::fake()->image('creation.jpg'), 'slug' => 'client-must-not-choose',
        ])->assertRedirect(route('admin.modeles.index'))->assertSessionHasNoErrors();
        $first = Modele::firstOrFail();
        $this->assertSame('robe-ete', $first->slug);
        $first->delete();

        $this->post(route('admin.modeles.store'), $this->data() + [
            'image_principale' => UploadedFile::fake()->image('autre.jpg'),
        ])->assertRedirect(route('admin.modeles.index'))->assertSessionHasNoErrors();
        $this->assertSame('robe-ete-2', Modele::firstOrFail()->slug);
    }

    public function test_editing_without_a_slug_preserves_the_existing_public_url(): void
    {
        $modele = $this->createModel();
        $this->put(route('admin.modeles.update', $modele), $this->data('Création renommée') + [
            'slug' => 'client-must-not-change-the-url',
        ])->assertRedirect(route('admin.modeles.edit', $modele))->assertSessionHasNoErrors();

        $this->assertSame('Création renommée', $modele->fresh()->nom);
        $this->assertSame('lien-existant', $modele->fresh()->slug);
    }

    public function test_names_without_slug_characters_receive_a_nonempty_slug(): void
    {
        $this->post(route('admin.modeles.store'), $this->data('✨') + [
            'image_principale' => UploadedFile::fake()->image('creation.jpg'),
        ])->assertRedirect(route('admin.modeles.index'))->assertSessionHasNoErrors();
        $this->assertSame('modele', Modele::firstOrFail()->slug);
    }
}
