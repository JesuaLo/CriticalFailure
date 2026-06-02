<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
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
        $personajes = Auth::user()->personajes()->with('sistemaDeJuego')->get();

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

        $personaje->load('user', 'sistemaDeJuego', 'atributos.atributo');

        return Inertia::render('Personajes/Show', [
            'personaje' => $personaje,
            'sistema' => $sistema,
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
