<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Award extends Model { use SoftDeletes; protected $fillable = ['titre','evenement','annee','description','image','statut']; protected function casts(): array { return ['statut'=>'boolean','annee'=>'integer']; } }
