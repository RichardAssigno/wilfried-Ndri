<?php

namespace Tests\Feature;

use App\Models\Commande;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTopbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_summary_requires_an_authenticated_administrator(): void
    {
        $this->getJson('/admin/topbar')->assertUnauthorized();
        $this->actingAs(User::factory()->create(['is_admin'=>false]))->getJson('/admin/topbar')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin'=>true]))->getJson('/admin/topbar')->assertOk()->assertJsonPath('count',0);
    }

    public function test_notifications_count_pending_items_without_marking_messages_read_and_escape_client_text(): void
    {
        $this->actingAs(User::factory()->create(['is_admin'=>true]));
        $payload=['nom'=>'Client','prenoms'=>'Test','telephone'=>'0102030405','taille'=>'M','couleur'=>'Bleu'];
        $order=Commande::create($payload+['statut'=>'nouvelle']);
        Commande::create($payload+['statut'=>'terminee']);
        $removed=Commande::create($payload+['statut'=>'nouvelle']); $removed->delete();
        $message=Contact::create(['nom'=>'<script>alert(1)</script>','email'=>'client@example.test','sujet'=>'Une question <img src=x onerror=alert(1)>','message'=>'Message privé','statut'=>'non_lu']);
        Contact::create(['nom'=>'Déjà lu','email'=>'read@example.test','sujet'=>'Lu','message'=>'Message','statut'=>'lu']);
        $response=$this->getJson('/admin/topbar')->assertOk()->assertJsonPath('count',2)->assertHeader('Cache-Control','no-store, private');
        $html=$response->json('html');
        $this->assertStringContainsString('Commande #'.$order->id,$html);
        $this->assertStringContainsString('&lt;script&gt;',$html);
        $this->assertStringNotContainsString('<script>',$html);
        $this->assertStringNotContainsString('<img src=x',$html);
        $this->assertStringNotContainsString('Message privé',$html);
        $this->assertSame('non_lu',$message->fresh()->statut);
        $order->update(['statut'=>'en_traitement']);
        $message->update(['statut'=>'lu']);
        $this->getJson('/admin/topbar')->assertOk()->assertJsonPath('count',0);
    }

    public function test_each_group_shows_at_most_three_items_and_preserves_the_total_count(): void
    {
        $this->actingAs(User::factory()->create(['is_admin'=>true]));
        foreach(range(1,5) as $i) Contact::create(['nom'=>'Contact '.$i,'email'=>'client@example.test','sujet'=>'Sujet '.$i,'message'=>'Contenu','statut'=>'non_lu']);
        $response=$this->getJson('/admin/topbar')->assertOk()->assertJsonPath('count',5);
        $this->assertStringContainsString('Contact 5',$response->json('html'));
        $this->assertStringNotContainsString('Contact 1',$response->json('html'));
        $this->assertStringContainsString('Tout voir',$response->json('html'));
    }

    public function test_admin_shell_renders_working_control_destinations_and_ajax_logout(): void
    {
        $this->actingAs(User::factory()->create(['is_admin'=>true,'name'=>'Admin Test']));
        $this->get('/admin/categories')->assertOk()->assertSee('topbar.js')->assertSee('topbar.css')
            ->assertSee('id="admin-sidebar-toggle"',false)->assertSee('data-topbar-search',false)
            ->assertSee('data-topbar-fullscreen',false)->assertSee('id="admin-user-menu"',false)
            ->assertSee('id="topbar-settings-dialog"',false)->assertSee('id="topbar-search-dialog"',false)
            ->assertSee(route('admin.logout'),false)->assertSee(route('admin.settings.edit'),false)->assertSee('Admin Test');
    }
}
