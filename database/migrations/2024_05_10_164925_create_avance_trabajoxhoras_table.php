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
        Schema::create('avance_trabajoxhoras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compomente_picking_id')->constrained()->onDelete('cascade');
            $table->foreignId('guia_remicion_id')->nullable()->constrained();
            $table->string('avances');
            $table->date('fecha');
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
        Schema::dropIfExists('avance_trabajoxhoras');
    }
};
