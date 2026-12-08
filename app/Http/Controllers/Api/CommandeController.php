<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommandeController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'modeles_id' => ['nullable', 'integer', Rule::exists('modeles', 'id')->whereNull('deleted_at')],
            'nom' => ['required', 'string', 'max:100'], 'prenoms' => ['required', 'string', 'max:150'],
            'telephone' => ['required', 'string', 'max:30'], 'email' => ['nullable', 'email', 'max:180'],
            'categorie' => ['nullable', 'string', 'max:100'], 'taille' => ['required', 'string', 'max:30'],
            'quantite' => ['required', 'integer', 'min:1', 'max:20'], 'couleur' => ['required', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'], 'urgence' => ['sometimes', 'boolean'],
        ]);

        $commande = Commande::create($data);
        $commande->refresh()->load('modele');
        $modele = $commande->modele?->nom ?? 'Création sur mesure';
        $urgence = $commande->urgence ? 'Oui' : 'Non';
        $summary = "Bonjour SOPHIS, je souhaite confirmer ma commande #{$commande->id}.\n\nModèle : {$modele}\nClient : {$commande->prenoms} {$commande->nom}\nTaille : {$commande->taille}\nQuantité : {$commande->quantite}\nCouleur : {$commande->couleur}\nUrgente : {$urgence}\nTéléphone : {$commande->telephone}";
        $whatsappNumber = Setting::query()->where('key', 'whatsapp')->value('value') ?: config('sophis.whatsapp');
        $whatsapp = 'https://wa.me/'.preg_replace('/\D+/', '', $whatsappNumber).'?text='.rawurlencode($summary);

        return response()->json(['message' => 'Votre demande a bien été enregistrée.', 'commande' => $commande, 'whatsapp_url' => $whatsapp], 201);
    }
}
