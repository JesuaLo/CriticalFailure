<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtributoDefinicion extends Model
{
    protected $table = 'atributo_definicion';

    protected $fillable = [
        'sistema_de_juego_id',
        'nombre',
        'abreviatura',
        'tipo_dato',
    ];

    public function sistemaDeJuego()
    {
        return $this->belongsTo(SistemaDeJuego::class, 'sistema_de_juego_id');
    }

    public function valores()
    {
        return $this->hasMany(AtributoPersonajeValor::class, 'atributo_definicion_id');
    }

    public function habilidades()
    {
        return $this->hasMany(HabilidadDefinicion::class, 'atributo_definicion_id');
    }
}
