<?php

namespace Database\Seeders;

use App\Models\HeaderMedia;
use App\Models\Setting;
use App\Support\StorefrontHeader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class InitialHeaderMediaSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(['key' => 'hero_media_type'], ['value' => 'video', 'type' => 'text']);
        foreach ([StorefrontHeader::defaults(), StorefrontHeader::values(Setting::publicValues())] as $values) {
            foreach (['image' => 'Photo de l’en-tête', 'video' => 'Film de l’en-tête'] as $type => $title) {
                if (!empty($values['hero_'.$type])) HeaderMedia::remember($values['hero_'.$type], $type, $title);
            }
        }
        foreach (Storage::disk('public')->allFiles('settings/header') as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (in_array($ext, ['mp4','webm','jpg','jpeg','png','webp'], true)) {
                HeaderMedia::remember($path, in_array($ext, ['mp4','webm'], true) ? 'video' : 'image', 'Média enregistré — '.basename($path));
            }
        }
    }
}
