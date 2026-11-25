<?php

namespace App\Http\Controllers;

use App\Models\TarjetaCliente;
use App\Models\Transaccion;
use Illuminate\Http\Request;

class TransaccionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transaccion = Transaccion::All();
        return $transaccion;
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
        $transaccion = new Transaccion();
        $transaccion->titulo_usuario = $request->titulo_usuario;
        $transaccion->nombres = $request->nombres;
        $transaccion->apellidos = $request->apellidos;
        $transaccion->email = $request->email;
        $transaccion->telefono = $request->telefono;
        $transaccion->metodo_pago = $request->metodo_pago;
        $transaccion->reserva = $request->reserva;
        $transaccion->save();

        if($request->metodo_pago == '3'){
            $tarjeta = new TarjetaCliente();
            $tarjeta->nombre = $request->nombre_tarjeta;
            $tarjeta->numero = $request->numero_tarjeta;
            $tarjeta->ccv = $request->ccv_tarjeta;
            $tarjeta->transaccion = $transaccion->id;
            $tarjeta->save();
        }

        $resultado = Transaccion::where('transaccions.id', $transaccion->id)
        ->join('metodo_pagos', 'transaccions.metodo_pago', 'metodo_pagos.id')
        ->select('transaccions.id', 'transaccions.nombres', 'transaccions.apellidos', 'transaccions.email', 'transaccions.telefono', 'transaccions.reserva', 'transaccions.titulo_usuario', 'metodo_pagos.nombre as metodo_pago')
        ->with('tarjeta_cliente')->get();

        return $resultado;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Transaccion  $transaccion
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //$transaccion = Transaccion::join('reservas', 'transaccions.reserva', 'reservas.id')->where('transaccions.id', $id)->with('tarjeta_cliente')->get();
        $transaccion = Transaccion::join('metodo_pagos', 'transaccions.metodo_pago', 'metodo_pagos.id')->where('transaccions.reserva', $id)->select('transaccions.id', 'transaccions.nombres', 'transaccions.apellidos', 'transaccions.email', 'transaccions.telefono', 'transaccions.reserva', 'transaccions.titulo_usuario', 'metodo_pagos.nombre as metodo_pago')->with('tarjeta_cliente')->get();
        return $transaccion;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Transaccion  $transaccion
     * @return \Illuminate\Http\Response
     */
    public function edit(Transaccion $transaccion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Transaccion  $transaccion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Transaccion $transaccion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Transaccion  $transaccion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Transaccion $transaccion)
    {
        //
    }
}
