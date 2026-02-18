<?php

namespace App\Models;

use App\Models\veterinary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class specialty extends Model
{
    use HasFactory;

    protected $table = 'specialties';
    protected $fillable = [
        'name',
        'description',
    ];

    public function veterinary()
    {
        return $this->hasMany(veterinary::class, 'especialidad_id');
    }
}
