<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStorefrontHeaderRequest;
use App\Models\Setting;
use App\Models\HeaderMedia;
use App\Support\PublicMedia;
use App\Support\StorefrontHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class StorefrontHeaderController extends Controller
{
    public function edit(): View
    {
        return view('admin.storefront-header.edit', [
            'values' => StorefrontHeader::values(Setting::publicValues()),
        ]);
    }

    public function update(UpdateStorefrontHeaderRequest $request)
    {
        $validated = $request->validated();
        $uploads = [];
        $old = [];
        try {
            foreach (['hero_image', 'hero_video', 'logo'] as $key) {
                if (! $request->hasFile($key)) continue;
                try {
                    $path = $request->file($key)->store('settings/header', 'public');
                    if (! is_string($path) || $path === '') throw new \RuntimeException('Upload failed.');
                    $uploads[$key] = $path;
                } catch (Throwable $exception) {
                    report($exception);
                    throw ValidationException::withMessages([$key => 'Impossible d’enregistrer ce média. Vérifiez l’espace et les droits du stockage.']);
                }
            }
            DB::transaction(function () use ($validated, $uploads, $request, &$old) {
                HeaderMedia::rememberCurrent();
                $changes = $validated['values'];
                // Only explicitly editable keys; no arbitrary setting can be written through this form.
                $keys = array_diff(array_keys(StorefrontHeader::defaults()), ['hero_image', 'hero_video']);
                $changes = array_intersect_key($changes, array_flip([...$keys, 'site_name']));
                $changes = array_merge($changes, $uploads);
                if (isset($uploads['logo'])) $changes['favicon'] = $uploads['logo'];
                elseif ($request->boolean('remove_logo')) $changes = array_merge($changes, ['logo' => null, 'favicon' => null]);
                $old = Setting::whereIn('key', array_keys($changes))->pluck('value')->all();
                foreach ($changes as $key => $value) {
                    $type = match ($key) {
                        'hero_video' => 'video',
                        'hero_image', 'logo', 'favicon' => 'image',
                        'hero_description' => 'textarea',
                        default => 'text',
                    };
                    Setting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => $type]);
                }
                foreach (['hero_image' => 'image', 'hero_video' => 'video'] as $key => $type) {
                    if (isset($uploads[$key])) HeaderMedia::remember($uploads[$key], $type, $request->file($key)->getClientOriginalName());
                }
            });
        } catch (Throwable $exception) {
            $this->cleanup(array_values($uploads));
            throw $exception;
        }
        $this->cleanup($old);
        return response()->json(['message' => 'En-tête de la vitrine enregistré.']);
    }

    private function cleanup(array $paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            if (! str_starts_with($path, 'settings/') || str_contains($path, '..')) continue;
            try {
                if (! Setting::where('value', $path)->exists() && ! HeaderMedia::withTrashed()->where('path', $path)->exists()) Storage::disk('public')->delete($path);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
