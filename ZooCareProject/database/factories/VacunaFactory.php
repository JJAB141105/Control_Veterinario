<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Species;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vacuna>
 */
class VacunaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Rabia', 'Sextuple', 'Triple Felina', 'Parvovirus', 'Moquillo', 'Leucemia']),
            'category_id' => Species::factory(),
            'dosis' => fake()->randomElement(['1', '2', '4', '3', '5']),
            'fecha' => fake()->dateTimeBetween('+1 year', '+10 year'),
        ];
    }
}
