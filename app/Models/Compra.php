<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;


    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class);
    }

    public function asesor()
    {
        return $this->belongsTo(\App\Models\Asesor::class);
    }

    public function automovil()
    {
        return $this->belongsTo(\App\Models\Automovil::class);
    }
}
