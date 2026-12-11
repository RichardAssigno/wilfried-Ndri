<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSectionController extends Controller
{
    public function index(Request $r)
    {
        $items = AboutSection::query()->orderBy('ordre')->get();

        return view('admin.about-sections.index', compact('items'));
    }

    public function create()
    {
        return view('admin.about-sections.form', ['item' => new AboutSection]);
    }

    public function store(Request $r)
    {
        $d = $this->data($r);
        if ($r->hasFile('image')) {
            $d['image'] = $r->file('image')->store('about', 'public');
        }AboutSection::create($d);

        return redirect()->route('admin.about-sections.index')->with('success', 'Section créée.');
    }

    public function edit(AboutSection $about_section)
    {
        return view('admin.about-sections.form', ['item' => $about_section]);
    }

    public function update(Request $r, AboutSection $about_section)
    {
        $d = $this->data($r);
        if ($r->hasFile('image')) {
            if ($about_section->image) {
                Storage::disk('public')->delete($about_section->image);
            }$d['image'] = $r->file('image')->store('about', 'public');
        }$about_section->update($d);

        return redirect()->route('admin.about-sections.index')->with('success', 'Section mise à jour.');
    }

    public function destroy(AboutSection $about_section)
    {
        if ($about_section->image) {
            Storage::disk('public')->delete($about_section->image);
        }$about_section->delete();

        return back()->with('success', 'Section supprimée.');
    }

    public function toggle(AboutSection $about_section)
    {
        $active = ! $about_section->statut;
        $about_section->update(['statut' => $active]);

        return back()->with('success', $active ? 'Section activée.' : 'Section désactivée.');
    }

    private function data(Request $r): array
    {
        $d = $r->validate(['titre' => ['required', 'string', 'max:180'], 'contenu' => ['required', 'string'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'ordre' => ['required', 'integer', 'min:0'], 'statut' => ['nullable', 'boolean']]);
        unset($d['image']);
        $d['statut'] = $r->boolean('statut');

        return $d;
    }
}
