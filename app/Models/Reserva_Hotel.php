<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva_Hotel extends Model
{
    use HasFactory;
    public $timestamps = False;

    protected $table = 'reserva__hotels';
    public function huespedes()
    {
        return $this->hasMany('App\Models\Huesped_Reserva', 'reserva', 'id');
    }
    public function habitaciones()
    {
        return $this->hasMany('App\Models\Habitacion_Reserva', 'reserva', 'id');
    }

}
