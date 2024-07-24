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
        Schema::create('checklist_distribucion_luces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribucion_id')->constrained()->onDelete('cascade');
            $table->string('luces_baja');
            $table->string('neblinero');
            $table->string('direccional_derecho');
            $table->string('direccional_izquierdo');
            $table->string('luces_parqueo');
            $table->string('luces_freno');
            $table->string('luces_reflectivo');
            $table->string('faro_derecho');
            $table->string('faro_izquierdo');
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
        Schema::dropIfExists('checklist_distribucion_luces');
    }
};
