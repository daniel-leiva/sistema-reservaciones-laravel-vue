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
        Schema::create('tarjeta_cliente_hotels', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->bigInteger('numero');
            $table->integer('ccv');
            $table->unsignedInteger('transaccion');
            $table->foreign('transaccion')->references('id')->on('transaccion_hotels');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tarjeta_cliente_hotels');
    }
};
