<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SistemaDeJuego;
use App\Models\AtributoDefinicion;
use App\Models\HabilidadDefinicion;
use App\Models\Personaje;
use App\Models\User;

class poblacion_prueba extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    // 2. Creamos el sistema
    $sistema = SistemaDeJuego::create([
        'nombre' => 'D&D 5e',
        'slug' => 'dnd-5e',
        'descripcion' => 'Sistema de prueba'
    ]);

    // 3. Creamos la definición de un atributo
        $dnd = SistemaDeJuego::where('slug', 'dnd-5e')->first();

        // 1. Definición de Atributos
        $atributos = [
            ['nombre' => 'Fuerza', 'abreviatura' => 'STR'],
            ['nombre' => 'Destreza', 'abreviatura' => 'DEX'],
            ['nombre' => 'Constitución', 'abreviatura' => 'CON'],
            ['nombre' => 'Inteligencia', 'abreviatura' => 'INT'],
            ['nombre' => 'Sabiduría', 'abreviatura' => 'WIS'],
            ['nombre' => 'Carisma', 'abreviatura' => 'CHA'],
        ];

        $defsInsertadas = [];
        foreach ($atributos as $at) {
            $defsInsertadas[$at['nombre']] = AtributoDefinicion::create([
                'sistema_de_juego_id' => $dnd->id,
                'nombre' => $at['nombre'],
                'abreviatura' => $at['abreviatura'],
                'tipo_dato' => 'integer',
            ]);
        }

        // 2. Definición de Habilidades (mapeadas a su atributo)
        $habilidades = [
            ['nombre' => 'Atletismo', 'attr' => 'Fuerza'],
            ['nombre' => 'Acrobacias', 'attr' => 'Destreza'],
            ['nombre' => 'Juego de Manos', 'attr' => 'Destreza'],
            ['nombre' => 'Sigilo', 'attr' => 'Destreza'],
            ['nombre' => 'Arcana', 'attr' => 'Inteligencia'],
            ['nombre' => 'Historia', 'attr' => 'Inteligencia'],
            ['nombre' => 'Investigación', 'attr' => 'Inteligencia'],
            ['nombre' => 'Naturaleza', 'attr' => 'Inteligencia'],
            ['nombre' => 'Religión', 'attr' => 'Inteligencia'],
            ['nombre' => 'Manejo de Animales', 'attr' => 'Sabiduría'],
            ['nombre' => 'Perspicacia', 'attr' => 'Sabiduría'],
            ['nombre' => 'Medicina', 'attr' => 'Sabiduría'],
            ['nombre' => 'Percepción', 'attr' => 'Sabiduría'],
            ['nombre' => 'Supervivencia', 'attr' => 'Sabiduría'],
            ['nombre' => 'Engaño', 'attr' => 'Carisma'],
            ['nombre' => 'Intimidación', 'attr' => 'Carisma'],
            ['nombre' => 'Interpretación', 'attr' => 'Carisma'],
            ['nombre' => 'Persuasión', 'attr' => 'Carisma'],
        ];

        foreach ($habilidades as $hab) {
            HabilidadDefinicion::create([
                'sistema_de_juego_id' => $dnd->id,
                'atributo_definicion_id' => $defsInsertadas[$hab['attr']]->id,
                'nombre' => $hab['nombre'],
            ]);
        }

    // 4. Creamos el personaje
    $user = User::first();
        $dnd = SistemaDeJuego::where('slug', 'dnd-5e')->first();

        $pj = Personaje::create([
            'nombre' => 'Kaelen el Sombrío',
            'user_id' => $user->id,
            'sistema_de_juego_id' => $dnd->id,
            'descripcion' => 'Un elfo astuto que prefiere las sombras.',
        ]);

        // Asignar Atributos (Ejemplo: Array de valores típicos)
        $valoresAtributos = [
            'Fuerza' => 10, 'Destreza' => 16, 'Constitución' => 12,
            'Inteligencia' => 14, 'Sabiduría' => 13, 'Carisma' => 10
        ];

        foreach ($valoresAtributos as $nombre => $valor) {
            $def = AtributoDefinicion::where('nombre', $nombre)->where('sistema_de_juego_id', $dnd->id)->first();
            $pj->atributos()->create([
                'atributo_definicion_id' => $def->id,
                'valor' => $valor
            ]);
        }

        // Asignar Habilidades (Solo un par para probar)
        $sigiloDef = HabilidadDefinicion::where('nombre', 'Sigilo')->first();
        $pj->habilidades()->create([
            'habilidad_definicion_id' => $sigiloDef->id,
            'entrenamiento' => 2, // Expertise
        ]);

        $percepcionDef = HabilidadDefinicion::where('nombre', 'Percepción')->first();
        $pj->habilidades()->create([
            'habilidad_definicion_id' => $percepcionDef->id,
            'entrenamiento' => 1, // Competencia
        ]);

    $this->command->info('¡Prueba de fuego superada! Datos creados con éxito.');

    }
}
