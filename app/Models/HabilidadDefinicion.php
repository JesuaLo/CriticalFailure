<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabilidadDefinicion extends Model
{
    protected $table = 'habilidades_definicion';

    protected $fillable = [
        'sistema_de_juego_id',
        'atributo_definicion_id',
        'nombre',
    ];

    public function sistemaDeJuego()
    {
        return $this->belongsTo(SistemaDeJuego::class, 'sistema_de_juego_id');
    }

    public function atributo()
    {
        return $this->belongsTo(AtributoDefinicion::class, 'atributo_definicion_id');
    }

    public function valores()
    {
        return $this->hasMany(HabilidadPersonajeValor::class, 'habilidad_definicion_id');
    }
}
