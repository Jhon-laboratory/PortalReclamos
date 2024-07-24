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
        Schema::create('checklist_distribucion_limpies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribucion_id')->constrained()->onDelete('cascade');
            $table->string('techo_lavado');
            $table->string('carpa_lavado');
            $table->string('furgon_sinbasura');
            $table->string('interior_cabina');
            $table->string('interior_cabina_orden');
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
        Schema::dropIfExists('checklist_distribucion_limpies');
    }
};
