<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tratamiento extends Model
{
    use HasFactory;
    protected $fillable = ['id_cita', 'enfermedad', 'vacuna_id', 'descripcion', 'fecha_inicio', 'fecha_fin', 'estado'];

    public function cita()
    {
        return $this->belongsTo(cita::class, 'id_cita');
    }
    public function vacuna()
    {
        return $this->belongsTo(vacuna::class, 'vacuna_id');
    }
}
