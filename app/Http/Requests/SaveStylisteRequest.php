<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveStylisteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'fonction' => ['nullable', 'string', 'max:180'],
            'presentation' => ['nullable', 'string', 'max:1200'],
            'histoire' => ['required', 'string', 'max:20000'],
            'specialites' => ['nullable', 'string', 'max:2000'],
            'citation' => ['nullable', 'string', 'max:500'],
            'localisation' => ['nullable', 'string', 'max:180'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'retirer_photo' => ['nullable', 'boolean'],
            'instagram' => ['nullable', 'url:http,https', 'max:2048'],
            'site_web' => ['nullable', 'url:http,https', 'max:2048'],
            'ordre' => ['required', 'integer', 'min:0', 'max:1000000'],
            'statut' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du styliste est obligatoire.',
            'histoire.required' => 'Renseignez l’histoire du styliste.',
            'photo.image' => 'Le portrait doit être une image.',
            'photo.mimes' => 'Choisissez un portrait JPG, PNG ou WEBP.',
            'photo.max' => 'Le portrait doit peser au maximum 2 Mo.',
            'instagram.url' => 'Renseignez un lien Instagram commençant par https:// ou http://.',
            'site_web.url' => 'Renseignez un site web commençant par https:// ou http://.',
            'ordre.min' => 'L’ordre d’affichage doit être positif ou nul.',
        ];
    }
}
