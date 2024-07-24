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
        Schema::create('checklist_distribucion_herrams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribucion_id')->constrained()->onDelete('cascade');
            $table->string('llanta_emergencia');
            $table->string('hidraulica');
            $table->string('cinturon_seguridad');
            $table->string('extintor');
            $table->string('velocimetro');
            $table->string('traba_llantas');
            $table->string('cono_seguridad');
            $table->string('linterna_emergencia');
            $table->string('martillo_emergencia');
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
        Schema::dropIfExists('checklist_distribucion_herrams');
    }
};
