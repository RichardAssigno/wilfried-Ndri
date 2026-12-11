<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $r)
    {
        $items = Category::withCount('modeles')->latest()->get();

        return view('admin.categories.index', compact('items'));
    }

    public function create()
    {
        return view('admin.categories.form', ['item' => new Category]);
    }

    public function store(Request $r)
    {
        Category::create($this->data($r));

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['item' => $category]);
    }

    public function update(Request $r, Category $category)
    {
        $category->update($this->data($r, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }

    public function toggle(Category $category)
    {
        $active = ! $category->statut;
        $category->update(['statut' => $active]);

        return back()->with('success', $active ? 'Catégorie activée.' : 'Catégorie désactivée.');
    }

    private function data(Request $r, ?Category $item = null): array
    {
        $r->merge(['slug' => $r->slug ?: Str::slug($r->libelle)]);
        $d = $r->validate(['libelle' => ['required', 'string', 'max:120'], 'slug' => ['required', 'string', 'max:140', Rule::unique('categories')->ignore($item)], 'statut' => ['nullable', 'boolean']]);
        $d['statut'] = $r->boolean('statut');

        return $d;
    }
}
