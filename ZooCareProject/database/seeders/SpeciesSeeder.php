<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Species;

class SpeciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $species = [
            'Otros',
            'Perro',
            'Gato',
            'Ave',
            'Reptil',
            'Pez',
        ];
        foreach ($species as $species) {
            Species::create([
                'nombre' => $species,
            ]);
        }
    }
}
