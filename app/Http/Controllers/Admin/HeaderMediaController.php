<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeaderMediaRequest;
use App\Models\HeaderMedia;
use App\Models\Setting;
use App\Support\StorefrontHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class HeaderMediaController extends Controller
{
    public function index()
    {
        return view('admin.storefront-header.media', [
            'items' => HeaderMedia::latest('id')->get(),
            'values' => StorefrontHeader::values(Setting::publicValues()),
        ]);
    }

    public function store(StoreHeaderMediaRequest $request)
    {
        $path = null;
        try {
            $path = $request->file('file')->store('settings/header', 'public');
            if (!is_string($path) || $path === '') {
                throw ValidationException::withMessages(['file' => 'Impossible d’enregistrer ce média. Vérifiez le stockage du serveur.']);
            }
            HeaderMedia::create([
                'title' => $request->validated('title'), 'path' => $path,
                'type' => str_starts_with($request->file('file')->getMimeType(), 'video/') ? 'video' : 'image',
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                try { Storage::disk('public')->delete($path); } catch (Throwable $cleanup) { report($cleanup); }
            }
            throw $exception;
        }
        return response()->json(['message' => 'Média ajouté à la liste. Cliquez sur « Activer » pour l’afficher.', 'redirect' => route('admin.header-media.index')]);
    }

    public function activate(HeaderMedia $headerMedia)
    {
        DB::transaction(function () use ($headerMedia) {
            // This single setting is the source of truth; exactly one type/path is displayed.
            $mode = Setting::firstOrCreate(['key' => 'hero_media_type'], ['value' => 'video', 'type' => 'text']);
            Setting::whereKey($mode->id)->lockForUpdate()->first();
            $media = HeaderMedia::whereKey($headerMedia->id)->lockForUpdate()->firstOrFail();
            Setting::updateOrCreate(['key' => 'hero_'.$media->type], ['value' => $media->path, 'type' => $media->type]);
            $mode->update(['value' => $media->type]);
        });
        return redirect()->route('admin.header-media.index')->with('success', 'Média activé dans l’en-tête.');
    }

    public function destroy(HeaderMedia $headerMedia)
    {
        DB::transaction(function () use ($headerMedia) {
            $mode = Setting::firstOrCreate(['key' => 'hero_media_type'], ['value' => 'video', 'type' => 'text']);
            Setting::whereKey($mode->id)->lockForUpdate()->first();
            $media = HeaderMedia::whereKey($headerMedia->id)->lockForUpdate()->firstOrFail();
            if ($media->isActive(StorefrontHeader::values(Setting::publicValues()))) {
                throw ValidationException::withMessages(['media' => 'Activez un autre média avant de supprimer celui qui est affiché.']);
            }
            // Files are retained so removing a library entry cannot break another reference.
            $media->delete();
        });
        return redirect()->route('admin.header-media.index')->with('success', 'Média retiré de la liste.');
    }
}
