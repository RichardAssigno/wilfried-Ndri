<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use App\Support\StorefrontHeader;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStorefrontHeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $rules = [
            'values' => ['required', 'array'],
            'values.site_name' => ['required', 'string', 'max:150'],
            'values.hero_media_type' => ['sometimes', 'required', Rule::in(['video', 'image'])],
            'values.hero_title' => ['required', 'string', 'max:100'],
            'values.hero_show_year' => ['required', 'boolean'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'extensions:mp4,webm', 'max:102400'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
        foreach (array_keys(StorefrontHeader::defaults()) as $key) {
            if (in_array($key, ['hero_image', 'hero_video'], true) || isset($rules['values.'.$key])) {
                continue;
            }
            $rules['values.'.$key] = str_ends_with($key, '_url')
                ? ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) {
                    // Internal paths, anchors, or explicit HTTP(S) only. Reject browser-normalized protocol-relative URLs.
                    if (preg_match('/[\x00-\x20\\\\]/', $value)
                        || (! preg_match('#^/(?!/)#', $value) && ! preg_match('/^#[\pL\pN_-]+$/u', $value)
                            && ! (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value)))) {
                        $fail('Utilisez un chemin du site (ex. /collections), une ancre (#maison) ou un lien https:// valide.');
                    }
                }]
                : ['nullable', 'string', 'max:'.($key === 'hero_description' ? 1200 : 180)];
        }
        return $rules;
    }

    public function after(): array
    {
        return [function ($validator) {
            $settings = StorefrontHeader::values(Setting::publicValues());
            $kind = $this->input('values.hero_media_type');
            $key = $kind === 'image' ? 'hero_image' : 'hero_video';
            if (in_array($kind, ['image', 'video'], true) && ! $this->hasFile($key) && empty($settings[$key])) {
                $validator->errors()->add($key, $kind === 'image' ? 'Ajoutez une photo pour ce mode d’affichage.' : 'Ajoutez une vidéo pour ce mode d’affichage.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'values.site_name.required' => 'Renseignez le nom du site.',
            'values.hero_title.required' => 'Renseignez le titre principal.',
            'hero_video.mimetypes' => 'Choisissez une vidéo MP4 ou WEBM.',
            'hero_video.extensions' => 'Choisissez une vidéo MP4 ou WEBM.',
            'hero_video.max' => 'La vidéo ne doit pas dépasser 100 Mo.',
            'hero_video.uploaded' => 'Le serveur a refusé la vidéo. Vérifiez sa taille et réessayez.',
            'hero_image.max' => 'La photo ne doit pas dépasser 5 Mo.',
            'hero_image.mimes' => 'Choisissez une photo JPG, PNG ou WEBP.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}
