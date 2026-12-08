<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modele extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['categories_id','nom','slug','description','prix','image_principale','delai_confection','matieres','statut'];
    protected function casts(): array { return ['prix' => 'decimal:2', 'statut' => 'boolean']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class, 'categories_id'); }
    public function images(): HasMany { return $this->hasMany(ModeleImage::class, 'modeles_id'); }
    public function commandes(): HasMany { return $this->hasMany(Commande::class, 'modeles_id'); }
}
