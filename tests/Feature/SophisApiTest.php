<?php

namespace Tests\Feature;

use App\Models\Modele;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SophisApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_catalog_endpoints_return_seeded_content(): void
    {
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(7)
            ->assertJsonPath('0.slug', 'homme');

        $this->getJson('/api/modeles')
            ->assertOk()
            ->assertJsonCount(6)
            ->assertJsonStructure([['id', 'nom', 'slug', 'category']]);

        $this->getJson('/api/modeles/aurea')
            ->assertOk()
            ->assertJsonPath('nom', 'Résonance Urbaine')
            ->assertJsonStructure(['images']);
    }

    public function test_catalog_can_be_filtered_by_category(): void
    {
        $this->getJson('/api/modeles?categorie=collection-speciale')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonFragment(['slug' => 'aurea']);
    }

    public function test_order_is_validated_saved_and_returns_current_whatsapp_link(): void
    {
        $modele = Modele::firstOrFail();
        Setting::updateOrCreate(['key' => 'whatsapp'], ['value' => '2250102030405', 'type' => 'text']);

        $payload = [
            'modeles_id' => $modele->id,
            'nom' => 'Kouassi',
            'prenoms' => 'Aya',
            'telephone' => '+225 07 01 02 03 04',
            'email' => 'aya@example.com',
            'taille' => 'M',
            'quantite' => 1,
            'couleur' => 'Or',
            'message' => 'Pour une cérémonie',
            'urgence' => true,
        ];

        $response = $this->postJson('/api/commandes', $payload)
            ->assertCreated()
            ->assertJsonPath('commande.statut', 'nouvelle')
            ->assertJsonPath('commande.urgence', true)
            ->assertJsonStructure(['whatsapp_url']);

        $this->assertStringStartsWith('https://wa.me/2250102030405?', $response->json('whatsapp_url'));
        $this->assertDatabaseHas('commandes', ['nom' => 'Kouassi', 'telephone' => '+225 07 01 02 03 04']);

        $this->postJson('/api/commandes', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nom', 'prenoms', 'telephone', 'taille', 'quantite', 'couleur']);
    }

    public function test_settings_endpoint_uses_logo_as_favicon_without_cache(): void
    {
        Setting::updateOrCreate(['key' => 'logo'], ['value' => 'settings/logo.jpg', 'type' => 'image']);
        Setting::updateOrCreate(['key' => 'favicon'], ['value' => 'settings/favicon.png', 'type' => 'image']);

        $response = $this->getJson('/api/settings')
            ->assertOk()
            ->assertJsonPath('logo', '/media/settings/logo.jpg')
            ->assertJsonPath('favicon', '/media/settings/logo.jpg');

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_contact_message_is_validated_and_saved(): void
    {
        $payload = [
            'nom' => 'Jean K.',
            'email' => 'jean@example.com',
            'sujet' => 'Collaboration',
            'message' => 'Je souhaite discuter d’une collaboration éditoriale.',
        ];

        $this->postJson('/api/contacts', $payload)->assertCreated();
        $this->assertDatabaseHas('contacts', ['email' => 'jean@example.com', 'statut' => 'non_lu']);
    }
}
