<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    use HasFactory;


    public function compras()
    {
        return $this->hasMany(\App\Models\Compra::class);
    }

    public function concencionario()
    {
        return $this->belongsTo(\App\Models\Concencionario::class);
    }
}
