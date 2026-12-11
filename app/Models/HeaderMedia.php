<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeaderMedia extends Model
{
    use SoftDeletes;

    protected $table = 'header_media';
    protected $fillable = ['title', 'path', 'type'];

    public static function remember(string $path, string $type, string $title): self
    {
        // Keep previous files available, including files that are no longer selected.
        return static::withTrashed()->firstOrCreate(['path' => $path], ['type' => $type, 'title' => mb_substr($title, 0, 180)]);
    }

    public function isActive(array $values): bool
    {
        return $values['hero_media_type'] === $this->type && ($values['hero_'.$this->type] ?? null) === $this->path;
    }

    public static function rememberCurrent(): void
    {
        $values = \App\Support\StorefrontHeader::values(Setting::publicValues());
        foreach (['image' => 'Photo de l’en-tête', 'video' => 'Film de l’en-tête'] as $type => $title) {
            if (!empty($values['hero_'.$type])) static::remember($values['hero_'.$type], $type, $title);
        }
    }
}
