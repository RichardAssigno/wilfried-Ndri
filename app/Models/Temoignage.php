<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Temoignage extends Model { use SoftDeletes; protected $fillable = ['nom','fonction','message','photo','statut']; protected function casts(): array { return ['statut'=>'boolean']; } }
