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
        Schema::create('distribucions', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('tipo_flota');
            $table->string('tipo_check');
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('checklist_placa_id')->constrained()->onDelete('cascade');
            $table->integer('km');
            $table->string('parabrisa');
            $table->string('Retrovisor_derecho');
            $table->string('Retrovisor_izquierdo');
            $table->string('puntoCiego_derecho');
            $table->string('puntoCiego_izquierdo');
            $table->char('limpiaparabrisa', '200');
            $table->char('caja_fuerte', '200');
            $table->integer('estado');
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
        Schema::dropIfExists('distribucions');
    }
};
