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
        Schema::create('chcklt_areamaquilas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('info_checklist_id')->constrained()->onDelete('cascade');
            $table->foreignId('seco_frio_id')->constrained()->onDelete('cascade');
            $table->foreignId('pasillo_id')->constrained()->onDelete('cascade');
            $table->string('zmla1');
            $table->char('zmlao1','255')->nullable();
            $table->string('zmla2');
            $table->char('zmlao2','255')->nullable();
            $table->string('zmla3');
            $table->char('zmlao3','255')->nullable();
            $table->string('zmla4');
            $table->char('zmlao4','255')->nullable();
            $table->string('zmla5');
            $table->char('zmlao5','255')->nullable();
            $table->string('zmla6');
            $table->char('zmlao6','255')->nullable();
            $table->string('zmla7');
            $table->char('zmlao7','255')->nullable();
            $table->string('zmla8');
            $table->char('zmlao8','255')->nullable();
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
        Schema::dropIfExists('chcklt_areamaquilas');
    }
};
