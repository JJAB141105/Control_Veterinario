<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserAdmin;
use Database\Seeders\SpeciesSeeder;
use Database\Seeders\SpecialtySeeder;
use Database\Seeders\QSLSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $this->call([
            TuitionSeeder::class,
            SpecialtySeeder::class,
            SpeciesSeeder::class,
            UserAdmin::class,
            QSLSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => 'admin123',
        ]);
    }
}
