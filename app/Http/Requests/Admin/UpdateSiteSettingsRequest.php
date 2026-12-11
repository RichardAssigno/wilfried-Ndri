<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'values' => ['required', 'array'],
            'values.*' => ['nullable', 'string', 'max:10000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.image' => 'Le logo doit être une image valide.',
            'logo.mimes' => 'Le logo doit être au format JPG, PNG ou WEBP.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
            'logo.uploaded' => 'Le serveur a refusé le logo pendant l’envoi. Vérifiez la taille du fichier et les limites d’envoi de l’hébergement.',
            'hero_image.uploaded' => 'Le serveur a refusé l’image principale pendant l’envoi. Vérifiez la taille du fichier et les limites d’envoi de l’hébergement.',
        ];
    }
}
