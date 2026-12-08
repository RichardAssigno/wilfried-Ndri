<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commande extends Model
{
    use SoftDeletes;
    protected $fillable = ['modeles_id','nom','prenoms','telephone','email','categorie','taille','quantite','couleur','message','urgence','statut'];
    protected function casts(): array { return ['urgence' => 'boolean', 'quantite' => 'integer']; }
    public function modele(): BelongsTo { return $this->belongsTo(Modele::class, 'modeles_id'); }
}
