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
        Schema::create('tipo__habitacions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->decimal('precio', $precision=20, $scale=2);
            $table->unsignedInteger('hotel');
            $table->foreign('hotel')->references('id')->on('hotels');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo__habitacions');
    }
};
