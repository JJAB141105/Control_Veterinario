<?php

namespace App\Models;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\species;

class pet extends Model
{
    use HasFactory;

    protected $table = 'pets';

    protected $fillable = [
        'owner_id',
        'nombre',
        'edad',
        'genero',
        'especie_id',
        'raza',
        'peso',
        'altura',
        'padecimiento',
        'fecha_nacimiento',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    public function especie()
    {
        return $this->belongsTo(species::class, 'especie_id');
    }
    public function getIconClassAttribute()
    {
        return match ($this->especie->nombre) {
            'Perro'   => 'dog',
            'Gato'    => 'cat',
            'Pez'     => 'fish',
            'Ave'     => 'dove',
            'Reptil'  => 'staff-snake',
            'Caballo' => 'horse',
            default   => 'paw',
        };
    }
    public function getColorClassAttribute()
    {
        return match ($this->especie->nombre) {
            'Perro'   => 'bg-sky-100 text-sky-500',
            'Gato'    => 'bg-violet-100 text-violet-500',
            'Pez'     => 'bg-orange-100 text-orange-500',
            'Ave'     => 'bg-emerald-100 text-emerald-500',
            'Reptil'  => 'bg-red-100 text-red-500',
            'Caballo' => 'bg-yellow-100 text-yellow-500',
            default   => 'bg-gray-100 text-gray-500',
        };
    }
}
