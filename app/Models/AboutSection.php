<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AboutSection extends Model { use SoftDeletes; protected $fillable = ['titre','contenu','image','ordre','statut']; protected function casts(): array { return ['statut'=>'boolean','ordre'=>'integer']; } }
