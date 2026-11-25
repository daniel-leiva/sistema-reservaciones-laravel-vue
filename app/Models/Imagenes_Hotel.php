<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagenes_Hotel extends Model
{
    use HasFactory;
    public $timestamps = False;
    protected $hidden = ['id', 'hotel'];

}
