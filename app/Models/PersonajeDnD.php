<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonajeDnD extends Personaje
{
    protected $table = 'personajes';
    // Aquí agrego las funciones y relaciones específicas para Personajes de D&D

    public function getModificadorAtributo($atributoNombre)
    {
        $atributoValor = collect($this->atributos)->first(
            function ($item) use ($atributoNombre) {
                return $item->atributo && $item->atributo->nombre === $atributoNombre;
            }
        );

        if ($atributoValor) {
            return (int) floor(($atributoValor->valor - 10) / 2);
        }

        return null;
    }

    public function getNivel(){
        return $this->nivel ?? 1;
    }

    public function getBonoCompetencia()
    {
        $nivel = $this->getNivel();

        return (int)ceil(1 + ($nivel / 4));
    }
}
