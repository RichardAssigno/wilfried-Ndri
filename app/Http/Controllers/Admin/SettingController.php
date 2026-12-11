<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Models\Setting;
use App\Models\HeaderMedia;
use App\Support\PublicMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class SettingController extends Controller
{
    public const FIELDS = [
        'site_name' => 'Nom du site',
        'slogan' => 'Slogan',
        'short_description' => 'Description courte',
        'whatsapp' => 'Numéro WhatsApp',
        'contact_email' => 'E-mail de contact',
        'address' => 'Adresse / localisation',
        'instagram' => 'Instagram SOPHIS',
        'zaady_instagram' => 'Instagram Zaady’s Fashion Day',
        'about_text' => 'Présentation du styliste',
        'victory_text' => 'Texte victoire Zaady’s Fashion Day 2026',
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::all()->keyBy('key'),
            'fields' => self::FIELDS,
        ]);
    }

    public function update(UpdateSiteSettingsRequest $request): RedirectResponse|JsonResponse
    {
        $images = [];
        $previousPaths = collect();

        try {
            // Upload before opening the transaction, so a slow disk does not hold DB locks.
            foreach (['hero_image', 'logo'] as $key) {
                if ($request->hasFile($key)) {
                    $images[$key] = $this->storeImage($request, $key);
                }
            }
            if (isset($images['logo'])) {
                $images['favicon'] = $images['logo'];
            }

            DB::transaction(function () use ($request, $images, &$previousPaths): void {
                if (isset($images['hero_image'])) HeaderMedia::rememberCurrent();
                $previousPaths = Setting::whereIn('key', array_keys($images))->pluck('value');
                foreach (self::FIELDS as $key => $label) {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        [
                            'value' => $request->input("values.$key"),
                            'type' => in_array($key, ['about_text', 'victory_text', 'short_description'], true)
                                ? 'textarea' : 'text',
                        ],
                    );
                }
                foreach ($images as $key => $path) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $path, 'type' => 'image']);
                    if ($key === 'hero_image') HeaderMedia::remember($path, 'image', $request->file($key)->getClientOriginalName());
                }
            });
        } catch (Throwable $exception) {
            $this->deleteManagedAssets(collect($images));
            throw $exception;
        }

        $this->deleteManagedAssets($previousPaths);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Paramètres enregistrés.',
                'images' => collect($images)->map(fn (string $path) => PublicMedia::url($path)),
            ]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Paramètres enregistrés.');
    }

    private function storeImage(UpdateSiteSettingsRequest $request, string $key): string
    {
        try {
            $path = $request->file($key)->store('settings', 'public');
            if (is_string($path) && $path !== '') {
                return $path;
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        throw ValidationException::withMessages([
            $key => 'Le serveur ne peut pas enregistrer cette image. Vérifiez l’espace disponible et les droits d’écriture du stockage.',
        ]);
    }

    private function deleteManagedAssets(Collection $paths): void
    {
        $paths
            ->filter(fn (?string $path) => $path && str_starts_with($path, 'settings/') && ! str_contains($path, '..'))
            ->unique()
            ->each(function (string $path): void {
                try {
                    // A shared logo/favicon (or another setting) may still use this file.
                    if (! Setting::where('value', $path)->exists() && ! HeaderMedia::withTrashed()->where('path', $path)->exists()) {
                        if (! Storage::disk('public')->delete($path)) {
                            report(new \RuntimeException('Unable to remove an obsolete settings image.'));
                        }
                    }
                } catch (Throwable $exception) {
                    // The save already succeeded; cleanup must not turn it into an upload error.
                    report($exception);
                }
            });
    }
}
