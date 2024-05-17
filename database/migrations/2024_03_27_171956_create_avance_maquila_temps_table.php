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
        Schema::create('avance_maquila_temps', function (Blueprint $table) {
            $table->id();
            $table->integer('cabecera_id');
            $table->integer('user_id');
            $table->integer('programacion_id');
            $table->string('avance_cantidad');
            $table->date('fecha_vencimiento');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('avance_maquila_temps');
    }
};
