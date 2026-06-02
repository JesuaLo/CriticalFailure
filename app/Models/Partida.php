<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Partida extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'sistema_de_juego_id',
        'master_id',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($partida) {

            $slug = Str::slug($partida->titulo);

            $count = static::whereRaw("slug ~ '^{$slug}(-[0-9]+)?$'")->count();

            $partida->slug = $count ? "{$slug}-{$count}" : $slug;
        });
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function sistemaDeJuego()
    {
        return $this->belongsTo(SistemaDeJuego::class, 'sistema_de_juego_id');
    }

    public function master()
    {
        return $this->belongsTo(User::class, 'master_id');
    }

    public function personajes()
    {
        return $this->hasMany(Personaje::class, 'partida_id');
    }
}
