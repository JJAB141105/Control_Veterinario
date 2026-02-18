<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\veterinary;
use App\Models\Specialty;
use App\Models\Tuition;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\veterinary>
 */
class VeterinaryFactory extends Factory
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
            'direccion' => fake()->address(),
            'password' => Hash::make('123456789'),
            'id_tuition' => Tuition::factory(),
            'MPPS' => fake()->unique()->numerify('MPPS-#####'),
            'especialidad_id' => Specialty::factory(),
        ];
    }
}
