<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class veterinary extends Authenticatable
{
    use HasFactory, Notifiable;
    public function tuition()
    {
        return $this->belongsTo(Tuition::class, 'id_tuition');
    }
    public function specialty()
    {
        return $this->belongsTo(specialty::class, 'especialidad_id');
    }

    protected $table = 'veterinary';
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'correo',
        'direccion',
        'password',
        'id_tuition',
        'MPPS',
        'especialidad',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
