<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\veterinary;
use App\Models\User;
use App\Models\owner;
use App\Models\species;
use App\Models\vacuna;
use App\Models\pet;
use App\Models\cita;

class UserAdmin extends Seeder
{
    public function run(): void
    {
        veterinary::create([
            'nombre' => 'veterinary',
            'apellido' => 'veterinary',
            'cedula' => '12345678',
            'telefono' => '12345678',
            'correo' => 'veterinary@veterinary.com',
            'direccion' => 'veterinary',
            'password' => Hash::make('veterinary123'),
            'colegiatura' => '12345678',
            'MPPS' => '12345678',
            'especialidad' => '12345678',

        ]);
        owner::create([
            'nombre' => 'owner',
            'apellido' => 'owner',
            'cedula' => '12345678',
            'telefono' => '12345678',
            'correo' => 'owner@owner.com',
            'direccion' => 'owner',
            'password' => Hash::make('owner123'),
        ]);
        species::create([
            'nombre' => 'Otros',
        ]);
        species::create([
            'nombre' => 'Perro',
        ]);
        species::create([
            'nombre' => 'Gato',
        ]);
        species::create([
            'nombre' => 'Ave',
        ]);
        species::create([
            'nombre' => 'Reptil',
        ]);
        species::create([
            'nombre' => 'Pez',
        ]);
        vacuna::create([
            'nombre' => 'Vacuna 1',
            'category_id' => 1,
            'dosis' => 1,
            'fecha' => '2026-02-05',
        ]);
        pet::create([
            'owner_id' => 1,
            'nombre' => 'pet',
            'edad' => 1,
            'genero' => 'M',
            'especie_id' => 1,
            'raza' => 'pet',
            'peso' => 1,
            'altura' => 1,
            'padecimiento' => 'pet',
            'fecha_nacimiento' => '2026-02-05',
        ]);
        cita::create([
            'id_owner' => 1,
            'id_pet' => 1,
            'id_veterinary' => 1,
            'fecha' => '2026-02-05',
            'hora_entrada' => '12:00',
            'hora_salida' => '12:00',
            'motivo' => 'pet',
            'recipe_medico' => '',
            'estado' => 'Pendiente',
        ]);
    }
}
