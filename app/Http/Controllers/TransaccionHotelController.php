<?php

namespace App\Http\Controllers;

use App\Models\TarjetaClienteHotel;
use App\Models\Transaccion;
use App\Models\TransaccionHotel;
use Illuminate\Http\Request;

class TransaccionHotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $transaccion = new TransaccionHotel();
        $transaccion->titulo_usuario = $request->titulo_contacto;
        $transaccion->nombres = $request->nombre_contacto;
        $transaccion->apellidos = $request->apellido_contacto;
        $transaccion->email = $request->email;
        $transaccion->telefono = $request->telefono;
        $transaccion->metodo_pago = $request->metodo_pago;
        $transaccion->reserva = $request->reserva;
        $transaccion->save();


        if($request->metodo_pago == '3'){
            $tarjeta = new TarjetaClienteHotel();
            $tarjeta->nombre = $request->nombre_tarjeta;
            $tarjeta->numero = $request->numero_tarjeta;
            $tarjeta->ccv = $request->ccv_tarjeta;
            $tarjeta->transaccion = $transaccion->id;
            $tarjeta->save();
        }

        $resultado = TransaccionHotel::where('transaccion_hotels.id', $transaccion->id)
        ->join('metodo_pagos', 'transaccion_hotels.metodo_pago', 'metodo_pagos.id')
        ->select(
            'transaccion_hotels.id',
            'transaccion_hotels.titulo_usuario',
            'transaccion_hotels.nombres',
            'transaccion_hotels.apellidos',
            'transaccion_hotels.email',
            'transaccion_hotels.telefono',
            'metodo_pagos.nombre as metodo_pago',
            'transaccion_hotels.reserva'
        )
        ->with('tarjeta_cliente')->get();

        return $resultado;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $transaccion = TransaccionHotel::join('metodo_pagos', 'transaccion_hotels.metodo_pago', 'metodo_pagos.id')
        ->where('transaccion_hotels.reserva', $id)
        ->select('transaccion_hotels.id', 'transaccion_hotels.nombres', 'transaccion_hotels.apellidos', 'transaccion_hotels.email', 'transaccion_hotels.telefono', 'transaccion_hotels.reserva', 'transaccion_hotels.titulo_usuario', 'metodo_pagos.nombre as metodo_pago')
        ->with('tarjeta_cliente')->get();

        return $transaccion;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function edit(TransaccionHotel $transaccionHotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TransaccionHotel $transaccionHotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TransaccionHotel  $transaccionHotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(TransaccionHotel $transaccionHotel)
    {
        //
    }
}
