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
        Schema::create('reserva__hotels', function (Blueprint $table) {
            $table->increments('id');
            $table->date('fecha_checkin');
            $table->date('fecha_checkout');
            $table->unsignedInteger('hotel');
            $table->foreign('hotel')->references('id')->on('hotels');
            $table->integer('total_huespedes');
            $table->integer('total_habitaciones');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reserva__hotels');
    }
};
