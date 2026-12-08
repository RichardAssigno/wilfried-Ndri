<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Modele;
use App\Support\PublicMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModeleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $modeles = Modele::query()->with('category')->where('statut', true)
            ->when($request->filled('categorie'), fn ($q) => $q->whereHas('category', fn ($category) => $category->where('slug', $request->string('categorie'))))
            ->latest()->get();

        $modeles->each(fn ($modele) => $this->present($modele));

        return response()->json($modeles);
    }

    public function show(string $slug): JsonResponse
    {
        $modele = Modele::query()->with(['category', 'images' => fn ($q) => $q->where('statut', true)])
            ->where('slug', $slug)->where('statut', true)->firstOrFail();

        $this->present($modele);

        return response()->json($modele);
    }

    private function present(Modele $modele): void
    {
        $modele->image_principale = $this->media($modele->image_principale);
        if ($modele->relationLoaded('images')) {
            $modele->images->each(fn ($image) => $image->image = $this->media($image->image));
        }
    }

    private function media(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return PublicMedia::url($path);
    }
}
