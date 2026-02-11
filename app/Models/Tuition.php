<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tuition extends Model
{
    protected $fillable = [
        'name',
    ];
    public function veterinary()
    {
        return $this->belongsTo(veterinary::class);
    }
}
