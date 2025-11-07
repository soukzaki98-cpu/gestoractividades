<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AlumnoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       return [
            'nombre' => $this->faker->name(),
            'curso' => $this->faker->randomElement([
                '1º ESO', '2º ESO', '3º ESO', '4º ESO',
                '1º Bachillerato', '2º Bachillerato'
            ]),
            'edad' => $this->faker->numberBetween(12, 18),
        ];

    }
}
