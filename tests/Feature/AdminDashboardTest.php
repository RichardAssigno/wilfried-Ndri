<?php

namespace Tests\Feature;

use App\Models\Commande;
use App\Models\Contact;
use App\Models\Modele;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_handles_an_empty_activity_history(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()
            ->assertViewHas('totalCommandes', 0)
            ->assertViewHas('tauxFinalisation', null)
            ->assertViewHas('maximumEvolution', 1)
            ->assertViewHas('evolution', fn ($months) => $months->count() === 6 && $months->sum('commandes') === 0)
            ->assertSee('Aucune commande ni aucun message sur cette période.')
            ->assertSee('Aucun modèle commandé pour le moment.');
    }

    public function test_dashboard_aggregates_real_activity_and_excludes_deleted_records(): void
    {
        $this->travelTo(Carbon::parse('2026-12-08 12:00:00'));
        $this->seed();
        $modele = Modele::firstOrFail();

        foreach ([['terminee', '2026-12-01'], ['terminee', '2026-07-01'], ['nouvelle', '2026-11-01'], ['en_traitement', '2026-06-30']] as [$status, $date]) {
            $commande = new Commande([
                'modeles_id' => $modele->id, 'nom' => 'Client', 'prenoms' => 'Test',
                'telephone' => '0102030405', 'taille' => 'M', 'couleur' => 'Bleu', 'statut' => $status,
            ]);
            $commande->created_at = $date.' 10:00:00';
            $commande->save();
        }
        $deleted = $commande->replicate();
        $deleted->created_at = now();
        $deleted->save();
        $deleted->delete();

        $message = Contact::create(['nom' => 'Client', 'email' => 'client@example.com', 'sujet' => 'Question', 'message' => 'Bonjour']);
        $deletedMessage = $message->replicate();
        $deletedMessage->save();
        $deletedMessage->delete();

        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()
            ->assertViewHas('totalCommandes', 4)
            ->assertViewHas('mensuel', 1)
            ->assertViewHas('tauxFinalisation', 50)
            ->assertViewHas('messagesNonLus', 1)
            ->assertViewHas('attenteAncienne', 2)
            ->assertViewHas('evolution', fn ($months) => $months->count() === 6
                && $months->sum('commandes') === 3 && $months->sum('messages') === 1
                && $months->first()['commandes'] === 1 && $months->last()['commandes'] === 1)
            ->assertViewHas('topModeles', fn ($models) => $models->first()->id === $modele->id
                && $models->first()->commandes_count === 4);
    }
}
