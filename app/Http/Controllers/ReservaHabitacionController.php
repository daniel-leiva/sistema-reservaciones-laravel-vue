<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\ReservaHabitacion;
use Illuminate\Http\Request;
use Termwind\Components\Hr;

class ReservaHabitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($hotel)
    {
        $habitaciones = Habitacion::join('hotels', 'hotels.id', 'habitacions.hotel')
        ->where('habitacions.hotel', $hotel)
        ->select(
            'habitacions.id',
            'habitacions.nombre',
            'habitacions.precio',
            'habitacions.capacidad',
            'hotels.nombre as hotel'
        )
        ->get();

        return $habitaciones;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReservaHabitacion  $reservaHabitacion
     * @return \Illuminate\Http\Response
     */
    public function show(ReservaHabitacion $reservaHabitacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReservaHabitacion  $reservaHabitacion
     * @return \Illuminate\Http\Response
     */
    public function edit(ReservaHabitacion $reservaHabitacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReservaHabitacion  $reservaHabitacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ReservaHabitacion $reservaHabitacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReservaHabitacion  $reservaHabitacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReservaHabitacion $reservaHabitacion)
    {
        //
    }
}
