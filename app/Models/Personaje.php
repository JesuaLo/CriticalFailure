<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Personaje extends Model
{
    protected $table = 'personajes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'user_id',
        'sistema_de_juego_id',
        'partida_id',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($personaje) {

            $slug = Str::slug($personaje->nombre);

            $count = static::whereRaw("slug ~ '^{$slug}(-[0-9]+)?$'")->count();

            $personaje->slug = $count ? "{$slug}-{$count}" : $slug;
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sistemaDeJuego()
    {
        return $this->belongsTo(SistemaDeJuego::class, 'sistema_de_juego_id');
    }

    public function partida()
    {
        return $this->belongsTo(Partida::class, 'partida_id');
    }

    public function atributos()
    {
        return $this->hasMany(AtributoPersonajeValor::class, 'personaje_id');
    }

    public function habilidades()
    {
        return $this->hasMany(HabilidadPersonajeValor::class, 'personaje_id');
    }

}
