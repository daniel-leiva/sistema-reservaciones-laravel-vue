<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Rutas para api Aerolinea
Route::get('/api/aerolinea', 'App\Http\Controllers\AerolineaController@index');
Route::post('/api/aerolinea', 'App\Http\Controllers\AerolineaController@store');

//Rutas para api Vuelo
Route::get('/api/vuelo', 'App\Http\Controllers\VueloController@index');
Route::post('/api/vuelo', 'App\Http\Controllers\VueloController@store');
Route::get('/api/vuelo/lista/','App\Http\Controllers\VueloController@lista');
Route::put('/api/vuelo', 'App\Http\Controllers\VueloController@update');
Route::delete('/api/vuelo', 'App\Http\Controllers\VueloController@destroy');
Route::get('/api/vuelo/{id}', 'App\Http\Controllers\VueloController@show');

//Rutas para api Reserva
Route::post('/api/reserva', 'App\Http\Controllers\ReservaController@store');
Route::get('/reserva_vuelo/{id}', 'App\Http\Controllers\ReservaController@index');

//Rutas para api Hotel
Route::post('/api/hotel', 'App\Http\Controllers\HotelController@store');
//Route::get('/api/hotel/{ciudad}', 'App\Http\Controllers\HotelController@index');
Route::get('/api/hotel', 'App\Http\Controllers\HotelController@index');
Route::get('/api/lista_hoteles/{ciudad}', 'App\Http\Controllers\HotelController@lista_hoteles');
Route::put('/api/hotel', 'App\Http\Controllers\HotelController@update');
Route::delete('/api/hotel', 'App\Http\Controllers\HotelController@destroy');
Route::get('/lista_hoteles', 'App\Http\Controllers\HotelController@lista');
Route::get('/api/hotel/lista/{filtro}','App\Http\Controllers\HotelController@lista');
Route::get('/reserva_hotel/{id}', 'App\Http\Controllers\ReservaHotelController@index');
Route::get('/api/hotel/{id}', 'App\Http\Controllers\HotelController@show');


//Ruta Detalles Hotel
Route::get('/api/hotel/{id}', 'App\Http\Controllers\HotelController@show');


//Ruta para Reservas de Hotel
Route::post('/api/reserva_hotel', 'App\Http\Controllers\ReservaHotelController@store');

//Ruta para Transacciones Reserva Hotel
Route::get('/api/transaccion_hotel', 'App\Http\Controllers\TransaccionHotelController@index');
Route::post('/api/transaccion_hotel', 'App\Http\Controllers\TransaccionHotelController@store');

//Rutas para filtrar vuelos por fecha
Route::get('/api/filtrar_vuelos/{filtro_fecha1}/{filtro_fecha2}', 'App\Http\Controllers\VueloController@filtro_vuelos');

//Rutas para lista de habitaciones
Route::get('/api/habitaciones_disponibles/{hotel}', 'App\Http\Controllers\ReservaHabitacionController@index');

//Ruta filtro hotels
Route::post('/api/filtrar_habitaciones/{hotel}', 'App\Http\Controllers\HabitacionController@filtro_habitaciones');

//Rutas Vistas
Route::get('/inicio', function () {
    return view('inicio');
});
Route::get('/lista_vuelos', function () {
    return view('lista_vuelos');
});
Route::get('/lista_hoteles', function () {
    return view('lista_hoteles');
});

//Ruta para listado de Reservas
Route::get('/lista_reservas', 'App\Http\Controllers\ReservaController@lista_reservas');
Route::get('/api/listado_reservas', 'App\Http\Controllers\ReservaController@listado_reservas');
Route::get('/api/reserva/{id}', 'App\Http\Controllers\ReservaController@show');
Route::get('/api/transaccion/{id}', 'App\Http\Controllers\TransaccionController@show');

//Ruta para Usuario
Route::post('/api/validar_usuario', 'App\Http\Controllers\UsuarioController@validar_usuario');