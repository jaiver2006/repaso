<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Automovil extends Model
{
    use HasFactory;


    public function compra()
    {
        return $this->hasOne(\App\Models\Compra::class);
    }

    public function concencionario()
    {
        return $this->belongsTo(\App\Models\Concencionario::class);
    }
}
