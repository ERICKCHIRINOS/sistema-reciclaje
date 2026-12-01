<?php

namespace Database\Factories;

use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    public function definition(): array
    {
        $lista = [
            'Botellas PET' => ['Plástico', 'Botellas plásticas de bebidas limpias y sin tapa.'],
            'Plástico HDPE' => ['Plástico', 'Envases rígidos de detergente y galones plásticos.'],
            'Cartón corrugado' => ['Papel y cartón', 'Cajas de cartón secas y plegadas.'],
            'Papel de oficina' => ['Papel y cartón', 'Hojas blancas, archivos y cuadernos sin espiral.'],
            'Papel periódico' => ['Papel y cartón', 'Periódicos, revistas y folletos secos.'],
            'Latas de aluminio' => ['Metales', 'Latas de bebidas de aluminio limpias.'],
            'Chatarra de hierro' => ['Metales', 'Piezas metálicas y recortes de hierro recuperables.'],
            'Botellas de vidrio' => ['Vidrio', 'Envases y botellas de vidrio enteras y enjuagadas.'],
        ];

        $nombre = fake()->unique()->randomElement(array_keys($lista));

        return [
            'nombre' => $nombre,
            'categoria' => $lista[$nombre][0],
            'descripcion' => $lista[$nombre][1],
            'unidad_medida' => 'kilogramo',
            'precio_referencia' => fake()->randomFloat(2, 3, 35),
            'estado' => true,
        ];
    }
}