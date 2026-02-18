<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\vacuna;
use App\Models\Species;
use App\Models\Owner;
use App\Models\veterinary;
use App\Models\specialty;
use App\Models\Tuition;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Vacuna::factory(20)->create([
            'category_id' => fn() => Species::inRandomOrder()->first()->id,
        ]);
        Owner::factory(50)->create();
        veterinary::factory(10)->create([
            'especialidad_id' => fn() => specialty::inRandomOrder()->first()->id,
            'colegiatura_id' => fn() => Tuition::inRandomOrder()->first()->id,
        ]);
    }
}
