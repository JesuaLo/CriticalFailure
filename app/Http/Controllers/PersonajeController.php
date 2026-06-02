<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use App\Models\PersonajeDnD;
use App\Models\SistemaDeJuego;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth as Auth;

class PersonajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function personajesUser()
    {
        /**
         * @var \App\Models\User|null $user
         */
        $user = Auth::user();

        if (!$user) {
            abort(403, 'No autorizado');
        }
        
        $personajes = $user?->personajes()->with('sistemaDeJuego')->get();

        return Inertia::render('Personajes/Index', [
            'personajes' => $personajes,
            'titulo' => 'Mis Personajes',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SistemaDeJuego $sistema, Personaje $personaje)
    {
        if ($personaje->sistema_de_juego_id !== $sistema->id) {
            abort(404);
        }

        if ($sistema->slug == 'dnd-5e') {
            $personaje = PersonajeDnD::find($personaje->id);
        }

        $personaje->load(
            'user',
            'sistemaDeJuego',
            'atributos.atributo',
            'habilidades.habilidad.atributo',
            );

        $extraData = [];
        if ($personaje instanceof PersonajeDnD) {

            $todasLasHabilidades = $sistema->habilidades()->with('atributo')->get();

            $extraData['dnd5e'] = [
                //'clase' => $personaje->clase,
                'nivel' => $personaje->nivel,
                //'raza' => $personaje->raza,
                //'puntos_de_vida' => $personaje->puntos_de_vida,
                'bono_competencia' => $personaje->getBonoCompetencia(),
                'modificadores'=> [
                    'Fuerza' => $personaje->getModificadorAtributo('Fuerza'),
                    'Destreza' => $personaje->getModificadorAtributo('Destreza'),
                    'Constitución' => $personaje->getModificadorAtributo('Constitución'),
                    'Inteligencia' => $personaje->getModificadorAtributo('Inteligencia'),
                    'Sabiduría' => $personaje->getModificadorAtributo('Sabiduría'),
                    'Carisma' => $personaje->getModificadorAtributo('Carisma'),
                ]
            ];
        }

        return Inertia::render('Personajes/Show', [
            'personaje' => $personaje,
            'sistema' => $sistema,
            'extraData' => $extraData,
            'habilidades' => $todasLasHabilidades,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personaje $personaje)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personaje $personaje)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personaje $personaje)
    {
        //
    }
}
