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
        Schema::create('checklist_distribucion_autos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribucion_id')->constrained()->onDelete('cascade');
            $table->string('frenos');
            $table->string('freno_emergente');
            $table->string('liquido_freno');
            $table->string('aceite_motor');
            $table->string('liquido_refrigerante');
            $table->string('balloneta');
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
        Schema::dropIfExists('checklist_distribucion_autos');
    }
};
