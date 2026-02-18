<?php

namespace App\Models;

use App\Models\Owner;
use App\Models\veterinary;
use App\Models\pet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'id_owner',
        'id_pet',
        'id_veterinary',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'motivo',
        'recipe_medico',
        'estado',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'id_owner');
    }

    public function veterinary()
    {
        return $this->belongsTo(Veterinary::class, 'id_veterinary');
    }

    public function pet()
    {
        return $this->belongsTo(pet::class, 'id_pet');
    }
}
