<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tuition extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function veterinary()
    {
        return $this->belongsTo(veterinary::class);
    }
}
