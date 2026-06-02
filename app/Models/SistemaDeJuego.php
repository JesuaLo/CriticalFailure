<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SistemaDeJuego extends Model
{
    protected $table = 'sistemas_de_juegos';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function personajes()
    {
        return $this->hasMany(Personaje::class, 'sistema_de_juego_id');
    }

    public function partidas()
    {
        return $this->hasMany(Partida::class, 'sistema_de_juego_id');
    }

    public function atributos()
    {
        return $this->hasMany(AtributoDefinicion::class, 'sistema_de_juego_id');
    }

    public function habilidades()
    {
        return $this->hasMany(HabilidadDefinicion::class, 'sistema_de_juego_id');
    }
}
