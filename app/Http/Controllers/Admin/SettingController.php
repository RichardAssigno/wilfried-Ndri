<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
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

    public function update(UpdateSiteSettingsRequest $request): RedirectResponse
    {
        foreach (self::FIELDS as $key => $label) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $request->input("values.$key"),
                    'type' => in_array($key, ['about_text', 'victory_text', 'short_description'], true)
                        ? 'textarea'
                        : 'text',
                ],
            );
        }

        $this->replaceImageSetting($request, 'hero_image');

        if ($request->hasFile('logo')) {
            $this->replaceSharedLogo($request);
        }

        return back()->with('success', 'Paramètres enregistrés.');
    }

    private function replaceImageSetting(UpdateSiteSettingsRequest $request, string $key): void
    {
        if (! $request->hasFile($key)) {
            return;
        }

        $newPath = $request->file($key)->store('settings', 'public');
        $previousPath = Setting::where('key', $key)->value('value');

        try {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $newPath, 'type' => 'image'],
            );
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPath);
            throw $exception;
        }

        $this->deleteManagedAssets(collect([$previousPath]), $newPath);
    }

    private function replaceSharedLogo(UpdateSiteSettingsRequest $request): void
    {
        $newPath = $request->file('logo')->store('settings', 'public');
        $previousPaths = Setting::whereIn('key', ['logo', 'favicon'])->pluck('value');

        try {
            DB::transaction(function () use ($newPath): void {
                foreach (['logo', 'favicon'] as $key) {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $newPath, 'type' => 'image'],
                    );
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPath);
            throw $exception;
        }

        $this->deleteManagedAssets($previousPaths, $newPath);
    }

    private function deleteManagedAssets(Collection $paths, string $replacement): void
    {
        $paths
            ->filter(fn (?string $path) => $path && ! str_starts_with($path, '/') && $path !== $replacement)
            ->unique()
            ->each(fn (string $path) => Storage::disk('public')->delete($path));
    }
}
