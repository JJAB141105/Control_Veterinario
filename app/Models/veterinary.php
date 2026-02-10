<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class veterinary extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'veterinary';
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'correo',
        'direccion',
        'password',
        'colegiatura',
        'MPPS',
        'especialidad',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
