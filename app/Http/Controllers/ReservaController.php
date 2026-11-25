<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\DetalleReserva;
use App\Models\Transaccion;
use Illuminate\Http\Request;
use Exception;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        return view('reserva', compact('id',));
    }

    public function lista_reservas()
    {
        return view('lista_reservas');
    }

    public function listado_reservas()
    {
        $listado_reservas = Reserva::with('detalle_reserva')->paginate(10);
        return $listado_reservas;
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

        //Crear la Reserva
        $reserva = new Reserva();
        $prefijo = 'NR';
        $ultimoRegistro = null;
        try{
            $ultimoRegistro = Reserva::orderByDesc('id')->first();
        }catch(Exception $ex){
            error_log("UNDEFINED");
        }

        if($ultimoRegistro === null){
            $reserva->numero_reserva = 'NR1';
        }else{
            $reserva->numero_reserva = $prefijo . $ultimoRegistro['id'] + 1;
        }

        $reserva->fecha = date('Y-m-d');
        $reserva->save();


        //Crear el Detalle de la Reserva
        $detalle_reserva = new DetalleReserva();
        $detalle_reserva->tipo_vuelo = $request->tipo_vuelo;    
        $detalle_reserva->clase_vuelo = $request->clase_vuelo;    
        $detalle_reserva->total_adultos = $request->total_adultos;    
        $detalle_reserva->total_niños = $request->total_niños;    
        $detalle_reserva->vuelo = $request->vuelo;    
        $detalle_reserva->reserva = $reserva->id;
        $detalle_reserva->save();
        

        //Consulta de Reserva y Detalle Reserva Creados
        $reporte_reserva = DetalleReserva::join('reservas', 'detalle_reservas.reserva', 'reservas.id')->join('vuelos', 'detalle_reservas.vuelo', 'vuelos.id')->where('reservas.id', $reserva->id)->select(
        'reservas.id',
        'reservas.fecha', 
        'detalle_reservas.tipo_vuelo', 
        'detalle_reservas.clase_vuelo', 
        'detalle_reservas.total_adultos', 
        'detalle_reservas.total_niños', 
        'reservas.numero_reserva', 
        'vuelos.codigo', 
        'vuelos.fecha',
        'vuelos.tiempo_vuelo',
        'vuelos.hora_salida',
        'vuelos.hora_llegada',
        'vuelos.ciudad_salida',
        'vuelos.ciudad_destino',
        'vuelos.aerolinea',
        'vuelos.precio_tarifa',
        )->get();


        return $reporte_reserva;

    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Reserva  $reserva
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $transaccion = Transaccion::where('reserva', $id)->with('tarjeta_cliente')->get();
        $reserva = Reserva::where('id', $id)->with('detalle_reserva')->with('transaccion.tarjeta_cliente')->get();
        return $reserva;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reserva  $reserva
     * @return \Illuminate\Http\Response
     */
    public function edit(Reserva $reserva)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reserva  $reserva
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reserva $reserva)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reserva  $reserva
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reserva $reserva)
    {
        //
    }
}
