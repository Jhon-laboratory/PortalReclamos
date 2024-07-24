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
        Schema::create('checklist_distribucion_sonidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribucion_id')->constrained()->onDelete('cascade');
            $table->string('bocina');
            $table->string('retro');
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
        Schema::dropIfExists('checklist_distribucion_sonidos');
    }
};
