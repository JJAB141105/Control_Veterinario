<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Owner extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'owner';

    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'correo',
        'direccion',
        'password',
        'id_veterinary',
        'key',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
