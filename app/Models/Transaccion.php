<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    use HasFactory;
    public $timestamps = False;

    protected $table = 'transaccions';
    public function tarjeta_cliente()
    {
        return $this->hasMany('App\Models\TarjetaCliente' , 'transaccion', 'id');
    }
}

