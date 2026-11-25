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
        Schema::create('transaccion_hotels', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo_usuario');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email');
            $table->integer('telefono');
            $table->unsignedInteger('metodo_pago');
            $table->foreign('metodo_pago')->references('id')->on('metodo_pagos');
            $table->unsignedInteger('reserva');
            $table->foreign('reserva')->references('id')->on('reserva__hotels');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaccion_hotels');
    }
};
