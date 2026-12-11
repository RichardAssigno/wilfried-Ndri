<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AwardController extends Controller
{
    public function index(Request $r)
    {
        $items = Award::query()->latest('annee')->get();

        return view('admin.awards.index', compact('items'));
    }

    public function create()
    {
        return view('admin.awards.form', ['item' => new Award]);
    }

    public function store(Request $r)
    {
        $d = $this->data($r);
        if ($r->hasFile('image')) {
            $d['image'] = $r->file('image')->store('awards', 'public');
        }Award::create($d);

        return redirect()->route('admin.awards.index')->with('success', 'Récompense créée.');
    }

    public function edit(Award $award)
    {
        return view('admin.awards.form', ['item' => $award]);
    }

    public function update(Request $r, Award $award)
    {
        $d = $this->data($r);
        if ($r->hasFile('image')) {
            if ($award->image) {
                Storage::disk('public')->delete($award->image);
            }$d['image'] = $r->file('image')->store('awards', 'public');
        }$award->update($d);

        return redirect()->route('admin.awards.index')->with('success', 'Récompense mise à jour.');
    }

    public function destroy(Award $award)
    {
        if ($award->image) {
            Storage::disk('public')->delete($award->image);
        }$award->delete();

        return back()->with('success', 'Récompense supprimée.');
    }

    public function toggle(Award $award)
    {
        $active = ! $award->statut;
        $award->update(['statut' => $active]);

        return back()->with('success', $active ? 'Récompense activée.' : 'Récompense désactivée.');
    }

    private function data(Request $r): array
    {
        $d = $r->validate(['titre' => ['required', 'string', 'max:180'], 'evenement' => ['required', 'string', 'max:180'], 'annee' => ['required', 'integer', 'min:1900', 'max:2100'], 'description' => ['required', 'string'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'statut' => ['nullable', 'boolean']]);
        unset($d['image']);
        $d['statut'] = $r->boolean('statut');

        return $d;
    }
}
