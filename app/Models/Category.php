<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['libelle', 'slug', 'statut'];
    protected function casts(): array { return ['statut' => 'boolean']; }
    public function modeles(): HasMany { return $this->hasMany(Modele::class, 'categories_id'); }
}
