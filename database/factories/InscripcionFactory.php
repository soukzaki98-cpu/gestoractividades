<?php

namespace Database\Factories;

use App\Models\Actividad;
use App\Models\Alumno;
use App\Models\Inscripcion;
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
       $actividad = Actividad::inRandomOrder()->first();
$alumno = Alumno::inRandomOrder()->first();

while (Inscripcion::where('actividad_id', $actividad->id)->where('alumno_id', $alumno->id)->exists()) {
    $actividad = Actividad::inRandomOrder()->first();
    $alumno = Alumno::inRandomOrder()->first();
}

return [
    'actividad_id' => $actividad->id,
    'alumno_id' => $alumno->id,
    'estado' => $this->faker->randomElement(['pendiente', 'aceptada', 'cancelada']),
];


    }
}
