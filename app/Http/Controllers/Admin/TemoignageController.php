<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Temoignage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemoignageController extends Controller
{
    public function index(Request $r)
    {
        $items = Temoignage::query()->latest()->get();

        return view('admin.temoignages.index', compact('items'));
    }

    public function create()
    {
        return view('admin.temoignages.form', ['item' => new Temoignage]);
    }

    public function store(Request $r)
    {
        $d = $this->data($r);
        if ($r->hasFile('photo')) {
            $d['photo'] = $r->file('photo')->store('temoignages', 'public');
        }Temoignage::create($d);

        return redirect()->route('admin.temoignages.index')->with('success', 'Témoignage créé.');
    }

    public function edit(Temoignage $temoignage)
    {
        return view('admin.temoignages.form', ['item' => $temoignage]);
    }

    public function update(Request $r, Temoignage $temoignage)
    {
        $d = $this->data($r);
        if ($r->hasFile('photo')) {
            if ($temoignage->photo) {
                Storage::disk('public')->delete($temoignage->photo);
            }$d['photo'] = $r->file('photo')->store('temoignages', 'public');
        }$temoignage->update($d);

        return redirect()->route('admin.temoignages.index')->with('success', 'Témoignage mis à jour.');
    }

    public function destroy(Temoignage $temoignage)
    {
        if ($temoignage->photo) {
            Storage::disk('public')->delete($temoignage->photo);
        }$temoignage->delete();

        return back()->with('success', 'Témoignage supprimé.');
    }

    public function toggle(Temoignage $temoignage)
    {
        $active = ! $temoignage->statut;
        $temoignage->update(['statut' => $active]);

        return back()->with('success', $active ? 'Témoignage activé.' : 'Témoignage désactivé.');
    }

    private function data(Request $r): array
    {
        $d = $r->validate(['nom' => ['required', 'string', 'max:150'], 'fonction' => ['nullable', 'string', 'max:180'], 'message' => ['required', 'string', 'max:2000'], 'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'statut' => ['nullable', 'boolean']]);
        unset($d['photo']);
        $d['statut'] = $r->boolean('statut');

        return $d;
    }
}
