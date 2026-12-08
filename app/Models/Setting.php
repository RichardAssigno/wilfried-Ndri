<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model { protected $fillable = ['key','value','type']; public static function publicValues(): array { return static::query()->pluck('value','key')->all(); } }
