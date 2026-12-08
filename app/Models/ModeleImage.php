<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModeleImage extends Model
{
    use SoftDeletes;
    protected $fillable = ['modeles_id', 'image', 'statut'];
    protected function casts(): array { return ['statut' => 'boolean']; }
    public function modele(): BelongsTo { return $this->belongsTo(Modele::class, 'modeles_id'); }
}
