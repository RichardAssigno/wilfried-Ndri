<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreHeaderMediaRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->is_admin; }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:180'],
            'file' => ['bail','required','file','mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm','extensions:jpg,jpeg,png,webp,mp4,webm','max:102400', function ($attribute, $file, $fail) {
                if (str_starts_with($file->getMimeType(), 'image/')) {
                    if ($file->getSize() > 5 * 1024 * 1024) $fail('La photo ne doit pas dépasser 5 Mo.');
                    if (@getimagesize($file->getRealPath()) === false) $fail('Choisissez une photo valide.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un nom à ce média.',
            'file.required' => 'Choisissez une photo ou une vidéo.',
            'file.mimetypes' => 'Formats acceptés : JPG, PNG, WEBP, MP4 ou WEBM.',
            'file.extensions' => 'Formats acceptés : JPG, PNG, WEBP, MP4 ou WEBM.',
            'file.max' => 'La vidéo ne doit pas dépasser 100 Mo.',
            'file.uploaded' => 'Le serveur a refusé le fichier. Vérifiez sa taille puis réessayez.',
        ];
    }
}
