<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\pet;
use App\Models\vacuna;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Species extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
    ];

    public function pets()
    {
        return $this->hasMany(pet::class);
    }

    public function vacunas()
    {
        return $this->hasMany(vacuna::class);
    }
}
