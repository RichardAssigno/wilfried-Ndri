<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Styliste extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom', 'fonction', 'presentation', 'histoire', 'specialites', 'citation',
        'localisation', 'photo', 'instagram', 'site_web', 'ordre', 'statut',
    ];

    protected function casts(): array
    {
        return ['ordre' => 'integer', 'statut' => 'boolean'];
    }
}
