<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\owner>
 */
class OwnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(),
            'apellido' => fake()->randomElement(),
            'cedula' => fake()->unique()->numberBetween(7000000, 34000000),
            'telefono' => fake()->unique()->numberBetween(10000000000, 99999999999),
            'correo' => fake()->unique()->email(),
            'direccion' => fake()->randomElement(),
            'password' => Hash::make('123456789'),
        ];
    }
}
