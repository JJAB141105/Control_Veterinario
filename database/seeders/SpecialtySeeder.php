<?php

namespace Database\Seeders;

use App\Models\Specialty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $specialty = [
            'Medicina General',
            'Cirugía General',
            'Cirugía Ortopédica',
            'Dermatología',
            'Cardiología',
            'Oftalmología',
            'Neurología',
            'Oncología',
            'Odontología',
            'Etología',
            'Fisioterapia',
            'Imagenología',
            'Animales Exóticos',
            'Medicina Felina',
            'Equinos',
            'Animales de Granja',
            'Reproducción',
            'Nutrición Clínica'
        ];
        foreach ($specialty as $specialty) {
            Specialty::create([
                'name' => $specialty,
            ]);
        }
    }
}
