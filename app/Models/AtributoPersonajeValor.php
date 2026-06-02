<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtributoPersonajeValor extends Model
{
    protected $table = 'atributo_personaje_valor';

    protected $fillable = [
        'atributo_definicion_id',
        'personaje_id',
        'valor',
    ];

    public function getModificadorDnd()
    {
        return floor(($this->valor - 10) / 2);
    }

    public function atributo()
    {
        return $this->belongsTo(AtributoDefinicion::class, 'atributo_definicion_id');
    }

    public function personaje()
    {
        return $this->belongsTo(Personaje::class, 'personaje_id');
    }
}
