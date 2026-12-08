<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Modele;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ModeleController extends Controller
{
    public function index(Request $r)
    {
        $items = Modele::with('category')
            
            ->when($r->categorie, fn ($q, $v) => $q->where('categories_id', $v))
            ->when($r->filled('statut'), fn ($q) => $q->where('statut', $r->boolean('statut')))
            ->latest()
            ->get();

        return view('admin.modeles.index', ['items' => $items, 'categories' => Category::orderBy('libelle')->get()]);
    }

    public function create()
    {
        return view('admin.modeles.form', ['item' => new Modele, 'categories' => Category::where('statut', 1)->orderBy('libelle')->get()]);
    }

    public function store(Request $r)
    {
        $d = $this->data($r);
        $d['image_principale'] = $r->file('image_principale')->store('modeles', 'public');
        Modele::create($d);

        return redirect()->route('admin.modeles.index')->with('success', 'Modèle créé.');
    }

    public function edit(Modele $modele)
    {
        $modele->load('images');

        return view('admin.modeles.form', ['item' => $modele, 'categories' => Category::orderBy('libelle')->get()]);
    }

    public function update(Request $r, Modele $modele)
    {
        $d = $this->data($r, $modele);
        if ($r->hasFile('image_principale')) {
            if ($modele->image_principale && ! str_starts_with($modele->image_principale, '/images/')) {
                Storage::disk('public')->delete($modele->image_principale);
            }$d['image_principale'] = $r->file('image_principale')->store('modeles', 'public');
        }$modele->update($d);

        return redirect()->route('admin.modeles.edit', $modele)->with('success', 'Modèle mis à jour.');
    }

    public function destroy(Modele $modele)
    {
        $modele->delete();

        return back()->with('success', 'Modèle supprimé.');
    }

    public function toggle(Modele $modele)
    {
        $modele->update(['statut' => ! $modele->statut]);

        return back()->with('success', 'Statut modifié.');
    }

    private function data(Request $r, ?Modele $item = null): array
    {
        $r->merge(['slug' => $r->slug ?: Str::slug($r->nom)]);
        $d = $r->validate(['categories_id' => ['required', 'exists:categories,id'], 'nom' => ['required', 'string', 'max:180'], 'slug' => ['required', 'string', 'max:190', Rule::unique('modeles')->ignore($item)], 'description' => ['required', 'string'], 'prix' => ['nullable', 'numeric', 'min:0'], 'image_principale' => [$item ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'delai_confection' => ['nullable', 'string', 'max:120'], 'matieres' => ['nullable', 'string', 'max:1000'], 'statut' => ['nullable', 'boolean']]);
        unset($d['image_principale']);
        $d['statut'] = $r->boolean('statut');

        return $d;
    }
}
