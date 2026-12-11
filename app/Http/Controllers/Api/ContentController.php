<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Award;
use App\Models\Setting;
use App\Models\Styliste;
use App\Models\Temoignage;
use App\Support\PublicMedia;
use App\Support\StorefrontHeader;
use Illuminate\Http\JsonResponse;

class ContentController extends Controller
{
    private function media(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return PublicMedia::url($path);
    }

    private function publicResponse(mixed $data): JsonResponse
    {
        return response()->json($data)->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function temoignages(): JsonResponse
    {
        $items = Temoignage::where('statut', 1)
            ->latest()
            ->get()
            ->each(fn ($item) => $item->photo = $this->media($item->photo));

        return $this->publicResponse($items);
    }

    public function settings(): JsonResponse
    {
        $values = StorefrontHeader::values(Setting::publicValues());

        foreach (['hero_image', 'hero_video', 'logo', 'favicon'] as $key) {
            if (isset($values[$key])) {
                $values[$key] = $this->media($values[$key]);
            }
        }

        if (! empty($values['logo'])) {
            $values['favicon'] = $values['logo'];
        }

        return $this->publicResponse($values);
    }

    public function aboutSections(): JsonResponse
    {
        $items = AboutSection::where('statut', 1)
            ->orderBy('ordre')
            ->get()
            ->each(fn ($item) => $item->image = $this->media($item->image));

        return $this->publicResponse($items);
    }

    public function awards(): JsonResponse
    {
        $items = Award::where('statut', 1)
            ->latest('annee')
            ->get()
            ->each(fn ($item) => $item->image = $this->media($item->image));

        return $this->publicResponse($items);
    }

    public function stylistes(): JsonResponse
    {
        $items = Styliste::where('statut', true)
            ->orderBy('ordre')->orderBy('id')->get()
            ->map(fn (Styliste $styliste) => [
                'id' => $styliste->id,
                'nom' => $styliste->nom,
                'fonction' => $styliste->fonction,
                'presentation' => $styliste->presentation,
                'histoire' => $styliste->histoire,
                'specialites' => $styliste->specialites,
                'citation' => $styliste->citation,
                'localisation' => $styliste->localisation,
                'photo' => $this->media($styliste->photo),
                'instagram' => $styliste->instagram,
                'site_web' => $styliste->site_web,
            ]);

        return $this->publicResponse($items);
    }
}
