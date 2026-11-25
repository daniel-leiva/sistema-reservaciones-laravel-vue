<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    public $timestamps = False;

    protected $table = 'hotels';
    public function tipo_habitacion()
    {
        return $this->hasMany('App\Models\Tipo_Habitacion' , 'hotel', 'id');
    }
    public function imagenes()
    {
        return $this->hasMany('App\Models\Imagenes_Hotel' , 'hotel', 'id');
    }
    
}

