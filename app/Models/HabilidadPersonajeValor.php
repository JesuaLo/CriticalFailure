<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabilidadPersonajeValor extends Model
{
    protected $table = 'habilidades_personaje_valor';

    protected $fillable = [
        'habilidad_definicion_id',
        'personaje_id',
        'entrenamiento',
    ];

    public function habilidad()
    {
        return $this->belongsTo(HabilidadDefinicion::class, 'habilidad_definicion_id');
    }

    public function personaje()
    {
        return $this->belongsTo(Personaje::class, 'personaje_id');
    }

}
