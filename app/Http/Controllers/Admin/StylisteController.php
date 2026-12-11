<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveStylisteRequest;
use App\Models\Styliste;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class StylisteController extends Controller
{
    public function index()
    {
        $items = Styliste::orderBy('ordre')->orderBy('id')->get();

        return view('admin.stylistes.index', compact('items'));
    }

    public function create()
    {
        return view('admin.stylistes.form', ['item' => new Styliste]);
    }

    public function store(SaveStylisteRequest $request): RedirectResponse
    {
        $this->save($request, new Styliste);

        return redirect()->route('admin.stylistes.index')->with('success', 'Styliste ajouté.');
    }

    public function edit(Styliste $styliste)
    {
        return view('admin.stylistes.form', ['item' => $styliste]);
    }

    public function update(SaveStylisteRequest $request, Styliste $styliste): RedirectResponse
    {
        $this->save($request, $styliste);

        return redirect()->route('admin.stylistes.index')->with('success', 'Profil du styliste mis à jour.');
    }

    public function destroy(Styliste $styliste): RedirectResponse
    {
        // Keep the portrait with the soft-deleted record so that it remains recoverable.
        $styliste->delete();

        return back()->with('success', 'Styliste supprimé.');
    }

    public function toggle(Styliste $styliste): RedirectResponse
    {
        $active = ! $styliste->statut;
        $styliste->update(['statut' => $active]);

        return back()->with('success', $active ? 'Styliste activé.' : 'Styliste désactivé.');
    }

    private function save(SaveStylisteRequest $request, Styliste $styliste): void
    {
        $data = $request->safe()->except(['photo', 'retirer_photo']);
        $data['statut'] = $request->boolean('statut');
        $oldPhoto = $styliste->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('stylistes', 'public');
            if (! is_string($newPhoto) || $newPhoto === '') {
                throw ValidationException::withMessages(['photo' => 'Le portrait n’a pas pu être enregistré. Réessayez.']);
            }
            $data['photo'] = $newPhoto;
        } elseif ($request->boolean('retirer_photo')) {
            $data['photo'] = null;
        }

        try {
            $styliste->fill($data)->save();
        } catch (Throwable $exception) {
            $this->deleteUnusedPortrait($newPhoto);
            throw $exception;
        }

        if ($oldPhoto !== $styliste->photo) {
            $this->deleteUnusedPortrait($oldPhoto);
        }
    }

    private function deleteUnusedPortrait(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'stylistes/') || str_contains($path, '..')) {
            return;
        }

        try {
            if (! Styliste::withTrashed()->where('photo', $path)->exists()) {
                Storage::disk('public')->delete($path);
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
