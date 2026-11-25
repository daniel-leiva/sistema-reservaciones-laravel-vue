<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vuelos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo', 100);
            $table->date('fecha');
            $table->time('tiempo_vuelo', $precision=0);
            $table->time('hora_salida', $precision=0);
            $table->time('hora_llegada', $precision=0);
            $table->string('ciudad_salida', 100);
            $table->string('ciudad_destino', 100);
            $table->unsignedInteger('aerolinea')->nullable();
            $table->foreign('aerolinea')->references('id')->on('aerolineas');
            $table->integer('precio_tarifa');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vuelos');
    }
};
