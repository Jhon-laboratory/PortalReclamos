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
        Schema::create('compomente_pickings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabecera_id')->constrained()->onDelete('cascade');
            $table->string('sku');
            $table->string('decripcion');
            $table->string('cantidad');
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
        Schema::dropIfExists('compomente_pickings');
    }
};
