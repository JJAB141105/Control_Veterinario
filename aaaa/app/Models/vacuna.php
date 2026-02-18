<?php

namespace App\Models;

use App\Models\species;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class vacuna extends Model
{
    use HasFactory;

    protected $table = 'vacuna';
    protected $fillable = [
        'nombre',
        'category_id',
        'dosis',
        'fecha',
    ];
    public function category()
    {
        return $this->belongsTo(species::class, 'category_id');
    }
}
