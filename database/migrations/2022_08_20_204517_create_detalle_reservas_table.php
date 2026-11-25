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
        Schema::create('detalle_reservas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tipo_vuelo');
            $table->string('clase_vuelo');
            $table->integer('total_adultos');
            $table->integer('total_niños');
            $table->unsignedInteger('vuelo')->nullable();
            $table->foreign('vuelo')->references('id')->on('vuelos');
            $table->unsignedInteger('reserva')->nullable();
            $table->foreign('reserva')->references('id')->on('reservas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('detalle_reservas');
    }
};
