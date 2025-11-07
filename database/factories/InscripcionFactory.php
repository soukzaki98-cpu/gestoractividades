<?php

namespace Database\Factories;

use App\Models\Actividad;
use App\Models\Alumno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class InscripcionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          return [
            'actividad_id' => Actividad::inRandomOrder()->first()->id ?? Actividad::factory(),
            'alumno_id' => Alumno::inRandomOrder()->first()->id ?? Alumno::factory(),
            'estado' => $this->faker->randomElement(['pendiente', 'aceptada', 'cancelada']),
        ];

    }
}
