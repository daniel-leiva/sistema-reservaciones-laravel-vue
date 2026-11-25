<?php

namespace App\Http\Controllers;

use App\Models\Reserva_Hotel;
use App\Models\Huesped_Reserva;
use App\Models\Habitacion_Reserva;
use App\Models\Transaccion;
use Illuminate\Http\Request;


class ReservaHotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        return view('reserva_hotel', compact('id',));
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
        if($request->fecha_checkin){
            $reserva_hotel = new Reserva_Hotel();
            $reserva_hotel->fecha_checkin = $request->fecha_checkin;
            $reserva_hotel->fecha_checkout = $request->fecha_checkout;
            $reserva_hotel->hotel = $request->hotel;
            $reserva_hotel->total_huespedes = $request->total_huespedes;
            $reserva_hotel->total_habitaciones = $request->total_habitaciones;
            $reserva_hotel->save();
        }


        //Ingreso de huespedes
        /*for($i = 0; $i < count($request->huespedes); $i++){
            $huespedes = new Huesped_Reserva();
            $huespedes->nombre = $request->huespedes[$i]['nombre'];
            $huespedes->apellido = $request->huespedes[$i]['apellido'];
            $huespedes->reserva = $reserva_hotel->id;
            $huespedes->save();
        }  */

        if($request->nombre_huesped){
            $huespedes = new Huesped_Reserva();
            $huespedes->nombre = $request->nombre_huesped;
            $huespedes->apellido = $request->apellido_huesped;
            $huespedes->reserva = $reserva_hotel->id;
            $huespedes->save();
        }

        
        //Ingreso de habitaciones
        /*for($a = 0; $a < count($request->habitaciones); $a++){
            $habitaciones = new Habitacion_Reserva();
            $habitaciones->reserva = $reserva_hotel->id;
            $habitaciones->tipo_habitacion = $request->habitaciones[$a]['tipo_habitacion'];
            $habitaciones->save();
        }*/

        if($request->tipo_habitacion){
            $habitaciones = new Habitacion_Reserva();
            //$habitaciones->reserva = $reserva_hotel->id;
            $habitaciones->reserva = $reserva_hotel->id;
            $habitaciones->tipo_habitacion = $request->tipo_habitacion;
            $habitaciones->save();
        }

        $resultado = Reserva_Hotel::where('id', $reserva_hotel->id)->with('huespedes')->with('habitaciones')->get();

        return $resultado;
        
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Reserva_Hotel  $reserva_Hotel
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $transaccion = Transaccion::where('reserva', $id)
        ->with('tarjeta_cliente')->get();
        $reserva = Reserva_Hotel::where('id', $id)
        ->with('detalle_reserva')
        ->with('transaccion_hotels.tarjeta_cliente')->get();

        return $reserva;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reserva_Hotel  $reserva_Hotel
     * @return \Illuminate\Http\Response
     */
    public function edit(Reserva_Hotel $reserva_Hotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reserva_Hotel  $reserva_Hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reserva_Hotel $reserva_Hotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reserva_Hotel  $reserva_Hotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reserva_Hotel $reserva_Hotel)
    {
        //
    }
}

