<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaccionHotel extends Model
{
    use HasFactory;
    public $timestamps = False;
    public function tarjeta_cliente()
    {
        return $this->hasMany('App\Models\TarjetaClienteHotel' , 'transaccion', 'id');
    }
}
