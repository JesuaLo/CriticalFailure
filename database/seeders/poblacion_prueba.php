<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class poblacion_prueba extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    // 2. Creamos el sistema
    $sistema = \App\Models\SistemaDeJuego::create([
        'nombre' => 'D&D 5e',
        'slug' => 'dnd-5e',
        'descripcion' => 'Sistema de prueba'
    ]);

    // 3. Creamos la definición de un atributo
    $fuerzaDef = \App\Models\AtributoDefinicion::create([
        'sistema_de_juego_id' => $sistema->id,
        'nombre' => 'Fuerza',
        'tipo_dato' => 'integer'
    ]);

    // 4. Creamos el personaje
    $personaje = \App\Models\Personaje::create([
        'nombre' => 'Aragorn',
        'user_id' => $user->id,
        'sistema_de_juego_id' => $sistema->id
    ]);

    // 5. ¡EL MOMENTO CLAVE!: Asignamos el valor
    \App\Models\AtributoPersonajeValor::create([
        'personaje_id' => $personaje->id,
        'atributo_definicion_id' => $fuerzaDef->id,
        'valor' => '18'
    ]);

    $this->command->info('¡Prueba de fuego superada! Datos creados con éxito.');
    }
}
