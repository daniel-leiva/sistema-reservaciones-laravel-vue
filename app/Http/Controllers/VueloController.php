<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Vuelo;
use Illuminate\Http\Request;

class VueloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vuelo = Vuelo::All();
        return $vuelo;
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

    public function filtro_vuelos($filtro_fecha1, $filtro_fecha2)
    {
        $filtrar_vuelos = Vuelo::whereBetween('fecha', [$filtro_fecha1, $filtro_fecha2])
        ->paginate(10);
        return $filtrar_vuelos;
    }

    
    public function lista()
    {
        $fecha = date('Y-m-d');
        $lista_vuelos = Vuelo::where([
            ['fecha', '>=', $fecha],
            //['ciudad_salida', '=', $ciudad_salida],
            //['ciudad_destino', '=', $ciudad_destino],
        ])->paginate(10);
        return $lista_vuelos;
    }


    public function store(Request $request)
    {
        //Crear nuevo Vuelo
        $vuelo = new Vuelo();

        //Generador Código del Vuelo
        $prefijo = 'CV';
        $ultimoRegistro = Vuelo::orderBy('id','DESC')->first();
        $vuelo->codigo = $prefijo . $ultimoRegistro['id'] + 1;
        $vuelo->fecha = $request->fecha;
        $vuelo->tiempo_vuelo = $request->tiempo_vuelo;
        $vuelo->hora_salida = $request->hora_salida;
        $vuelo->hora_llegada = $request->hora_llegada;
        $vuelo->ciudad_salida = $request->ciudad_salida;
        $vuelo->ciudad_destino = $request->ciudad_destino;
        $vuelo->aerolinea = $request->aerolinea;
        $vuelo->precio_tarifa = $request->precio_tarifa;
        
        $vuelo->save();

        return $vuelo;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $vuelo = Vuelo::findOrFail($id);
        return $vuelo;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function edit(Vuelo $vuelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vuelo $vuelo)
    {

        $vuelo = Vuelo::findOrFail($request->id_vuelo);
        if($request->has('fecha')){$vuelo->fecha = $request->fecha;}
        if($request->has('tiempo_vuelo')){$vuelo->tiempo_vuelo = $request->tiempo_vuelo;}
        if($request->has('hora_salida')){$vuelo->hora_salida = $request->hora_salida;}
        if($request->has('hora_llegada')){$vuelo->hora_llegada = $request->hora_llegada;}
        if($request->has('ciudad_salida')){$vuelo->ciudad_salida = $request->ciudad_salida;}
        if($request->has('ciudad_destino')){$vuelo->ciudad_destino = $request->ciudad_destino;}
        if($request->has('aerolinea')){$vuelo->aerolinea = $request->aerolinea;}
        if($request->has('precio_tarifa')){$vuelo->precio_tarifa = $request->precio_tarifa;}
    
        $vuelo->save();
        return $vuelo;
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Vuelo $vuelo)
    {
        $vueloEliminar = Vuelo::findOrFail($request->id_vuelo)->delete();
        return abort(404);
    }
}
