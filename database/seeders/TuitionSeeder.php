<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tuition;

class TuitionSeeder extends Seeder
{
    public function run(): void
    {
        $tuition = [
            'CMVAMA',
            'CMVANZ',
            'CMVAPU',
            'CMVEA',
            'CMVBOL',
            'CMVCAR',
            'CMVDEL',
            'CMVBAR',
            'CMVFAL',
            'CMVCOJ',
            'CMVDF',
            'CMVGUA',
            'CMVLAR',
            'CMVMER',
            'CMVMIR',
            'CMVMON',
            'CMVNE',
            'CMVPOR',
            'CMVSUC',
            'CMVTAC',
            'CMVTRU',
            'CMVYAR',
            'CMVZUL',
            'CMVVAR',
        ];
        foreach ($tuition as $tuition) {
            Tuition::create([
                'name' => $tuition,
            ]);
        }
    }
}
