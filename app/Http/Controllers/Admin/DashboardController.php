<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Contact;
use App\Models\Modele;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();
        $start = $now->copy()->startOfMonth()->subMonths(5);
        $compteurs = Commande::query()->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')->pluck('total', 'statut');
        $totalCommandes = (int) $compteurs->sum();

        $commandesParMois = Commande::query()->whereBetween('created_at', [$start, $now])
            ->selectRaw('SUBSTR(created_at, 1, 7) as mois, COUNT(*) as total')
            ->groupBy('mois')->pluck('total', 'mois');
        $messagesParMois = Contact::query()->whereBetween('created_at', [$start, $now])
            ->selectRaw('SUBSTR(created_at, 1, 7) as mois, COUNT(*) as total')
            ->groupBy('mois')->pluck('total', 'mois');

        $evolution = collect(range(0, 5))->map(function ($index) use ($start, $commandesParMois, $messagesParMois) {
            $month = $start->copy()->addMonths($index);

            return [
                'libelle' => ucfirst($month->locale('fr')->translatedFormat('M Y')),
                'commandes' => (int) ($commandesParMois[$month->format('Y-m')] ?? 0),
                'messages' => (int) ($messagesParMois[$month->format('Y-m')] ?? 0),
            ];
        });

        return view('admin.dashboard', [
            'compteurs' => $compteurs,
            'totalCommandes' => $totalCommandes,
            'mensuel' => (int) ($commandesParMois[$now->format('Y-m')] ?? 0),
            'totalModeles' => Modele::count(),
            'modelesPublies' => Modele::where('statut', true)->count(),
            'messagesNonLus' => Contact::where('statut', 'non_lu')->count(),
            'tauxFinalisation' => $totalCommandes > 0
                ? 100 * ($compteurs['terminee'] ?? 0) / $totalCommandes : null,
            'evolution' => $evolution,
            'maximumEvolution' => max(1, $evolution->max('commandes'), $evolution->max('messages')),
            'attenteAncienne' => Commande::whereIn('statut', ['nouvelle', 'en_traitement'])
                ->where('created_at', '<', $now->copy()->subDays(30))->count(),
            'topModeles' => Modele::withCount('commandes')->whereHas('commandes')
                ->orderByDesc('commandes_count')->orderBy('nom')->limit(5)->get(),
            'commandes' => Commande::with('modele')->latest()->orderByDesc('id')->limit(10)->get(),
        ]);
    }
}
