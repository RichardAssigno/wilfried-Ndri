<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Modele;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommandeController extends Controller
{
    public const STATUSES = ['nouvelle', 'en_traitement', 'confirmee', 'terminee', 'annulee'];

    public function index(Request $r)
    {
        $items = Commande::with('modele')
            
            ->when($r->statut, fn ($q, $v) => $q->where('statut', $v))
            ->when($r->filled('urgence'), fn ($q) => $q->where('urgence', $r->boolean('urgence')))
            ->when($r->modele, fn ($q, $v) => $q->where('modeles_id', $v))
            ->latest()
            ->get();

        return view('admin.commandes.index', ['items' => $items, 'modeles' => Modele::orderBy('nom')->get(), 'statuses' => self::STATUSES]);
    }

    public function show(Commande $commande)
    {
        return view('admin.commandes.show', ['item' => $commande->load('modele'), 'statuses' => self::STATUSES]);
    }

    public function update(Request $r, Commande $commande)
    {
        $commande->update($r->validate(['statut' => ['required', Rule::in(self::STATUSES)]]));

        return back()->with('success', 'Statut mis à jour.');
    }
}
