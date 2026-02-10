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

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    public function especie()
    {
        return $this->belongsTo(species::class, 'especie_id');
    }
}
