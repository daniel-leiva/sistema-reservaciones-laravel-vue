<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Imagenes_Hotel;
use App\Models\Tipo_Habitacion;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$hotelCiudad = Hotel::where('ciudad', $request->ciudad)->get();
        $hoteles = Hotel::with('tipo_habitacion')->with('imagenes')->orderBy('capacidad', 'DESC')->get();

        return $hoteles;

    }

    public function lista($filtro)
    {   
        if($filtro == '0'){
            $lista_hoteles = Hotel::with('tipo_habitacion')
            ->with('imagenes')
            ->paginate(3);
        }

        if($filtro == 'calificacionASC'){
            $lista_hoteles = Hotel::with('tipo_habitacion')
            ->with('imagenes')
            ->orderBy('calificacion', 'ASC')
            ->paginate(3);
        }

        if($filtro == 'calificacionDESC'){
            $lista_hoteles = Hotel::with('tipo_habitacion')
            ->with('imagenes')
            ->orderBy('calificacion', 'DESC')
            ->paginate(3);
        }

        if($filtro == 'nombreASC'){
            $lista_hoteles = Hotel::with('tipo_habitacion')
            ->with('imagenes')
            ->orderBy('nombre', 'ASC')
            ->paginate(3);
        }

        if($filtro == 'nombreDESC'){
            $lista_hoteles = Hotel::with('tipo_habitacion')
            ->with('imagenes')
            ->orderBy('nombre', 'DESC')
            ->paginate(3);
        }

       /*if($filtro == 'tarifaASC'){
            $lista_hoteles = Hotel::with(['tipo_habitacion' => function($tipo_habitacion) {
                $tipo_habitacion->orderBy('precio','ASC');
           }])
            ->with('imagenes')
            ->paginate(3);
        }*/

        /*if($filtro == 'tarifaDESC'){
            $lista_hoteles = Hotel::with(['tipo_habitacion' => function($tipo_habitacion) {
                $tipo_habitacion->orderBy('precio','DESC');
           }])
            ->with('imagenes')
            ->paginate(3);
        }*/
        
        return $lista_hoteles;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lista_hoteles($ciudad)
    {
        $hoteles = Hotel::where('ciudad', '=', $ciudad)->with('tipo_habitacion')->with('imagenes')->get();

        return $hoteles;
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
        $hotel = new Hotel();
        $hotel->nombre = $request->nombre;
        $hotel->ciudad = $request->ciudad;
        $hotel->descripcion = $request->descripcion;
        $hotel->capacidad = $request->capacidad;
        $hotel->save();

        if($request->has('tipo_habitacion')){
            for($i = 0; $i < count($request->tipo_habitacion); $i++){
                $tipo_habitacion = new Tipo_Habitacion();
                $tipo_habitacion->nombre = $request->tipo_habitacion[$i]['nombre'];
                $tipo_habitacion->precio = $request->tipo_habitacion[$i]['precio'];
                $tipo_habitacion->hotel = $hotel->id;
                $tipo_habitacion->save();
            }
        }
        
        if($request->has('imagen_hotel')){
            for($a = 0; $a < count($request->imagen_hotel); $a++){
                $imagen_hotel = new Imagenes_Hotel();
                $imagen_hotel->nombre = $request->imagen_hotel[$a]['nombre'];
                $imagen_hotel->url = $request->imagen_hotel[$a]['url'];
                $imagen_hotel->hotel = $hotel->id;
                $imagen_hotel->save();
            }
        }

        $resultado = Hotel::where('id', $hotel->id)->with('tipo_habitacion')->with('imagenes')->get();
        
        /*$info_hotel = Tipo_Habitacion::join('hotels', 'tipo__habitacions.hotel', 'hotels.id')->select(
            'hotels.nombre as hotel',
            'hotels.ciudad as ciudad',
            'hotels.descripcion as descripcion',
            'tipo__habitacions.nombre as tipo habitación',
            'tipo__habitacions.precio as precio habitación'
        )->get();*/

        return $resultado;
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $hotel = Hotel::where('id', $id)->with('tipo_habitacion')->get();
        return $hotel;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function edit(Hotel $hotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Hotel $hotel)
    {
        $hotel = Hotel::findOrFail($request->id);
        if($request->has('nombre')){$hotel->nombre = $request->nombre;}
        if($request->has('ciudad')){$hotel->ciudad = $request->ciudad;}
        if($request->has('descripcion')){$hotel->descripcion = $request->descripcion;}
        if($request->has('capacidad')){$hotel->capacidad = $request->capacidad;}
        $hotel->save();

        if($request->has('tipo_habitacion')){
            for($i = 0; $i < count($request->tipo_habitacion); $i++){
                $tipo_habitacion = Tipo_Habitacion::findOrFail($request->tipo_habitacion[$i]['id']);
                $tipo_habitacion->precio =$request->tipo_habitacion[$i]['precio'];
                $tipo_habitacion->nombre =$request->tipo_habitacion[$i]['nombre'];
                $tipo_habitacion->save();

            }
        }

        if($request->has('imagen_hotel')){
            for($a = 0; $a < count($request->imagen_hotel); $a++){
                $imagen_hotel = Imagenes_Hotel::findOrFail($request->imagen_hotel[$a]['id']);
                $imagen_hotel->nombre =$request->imagen_hotel[$a]['nombre'];
                $imagen_hotel->url =$request->imagen_hotel[$a]['url'];
                $imagen_hotel->save();

            }
        }
        $resultado = Hotel::where('id', $hotel->id)->with('tipo_habitacion')->with('imagenes')->get();
        return $resultado;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,Hotel $hotel)
    {
        $hotelEliminar = Hotel::findOrFail($request->id_hotel)->delete();
        return abort(404);
    }
}
