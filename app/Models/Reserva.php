<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;
    public $timestamps = False;

    public function detalle_reserva()
    {
        return $this->hasMany('App\Models\DetalleReserva', 'reserva', 'id');
    }

    public function transaccion()
    {
        return $this->hasMany('App\Models\Transaccion', 'reserva', 'id');
    }
}
