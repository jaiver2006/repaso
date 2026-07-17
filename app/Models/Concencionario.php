<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concencionario extends Model
{
    use HasFactory;

    public function asesores()
    {
        return $this->hasMany(\App\Models\Asesor::class);
    }

    public function automoviles()
    {
        return $this->hasMany(\App\Models\Automovil::class);
    }
}
