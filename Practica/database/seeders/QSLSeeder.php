<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\vacuna;
use App\Models\Species;
use App\Models\Owner;
use App\Models\veterinary;
use App\Models\specialty;
use App\Models\Tuition;


class QSLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vacuna::factory(20)->create([
            'category_id' => fn() => Species::inRandomOrder()->first()->id,
        ]);
        Owner::factory(50)->create();
        veterinary::factory(10)->create([
            'especialidad_id' => fn() => specialty::inRandomOrder()->first()->id,
            'id_tuition' => fn() => Tuition::inRandomOrder()->first()->id,
        ]);
    }
}
