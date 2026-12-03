<?php

namespace Database\Factories;

use App\Models\Paquete;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaqueteFactory extends Factory
{
    public function definition(): array
    {
        $lista = [
            'Reciclaje residencial' => 'Recolección periódica de materiales reciclables en viviendas.',
            'Comercio sostenible' => 'Recolección de cartón, papel y plástico en pequeños comercios.',
            'Oficina ecológica' => 'Recolección programada de papel, cartón y envases.',
            'Empresa responsable' => 'Servicio de recolección y clasificación para empresas.',
            'Gestión integral' => 'Recolección, clasificación y traslado de materiales reciclables.',
        ];

        $nombre = fake()->unique()->randomElement(array_keys($lista));

        return [
            'nombre' => $nombre,
            'descripcion' => $lista[$nombre],
            'precio' => fake()->randomFloat(2, 400, 3500),
            'duracion' => fake()->randomElement(['Semanal', 'Quincenal', 'Mensual']),
            'estado' => true,
        ];
    }
}