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
        Schema::create('chcklt_cuartobaterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('info_checklist_id')->constrained()->onDelete('cascade');
            $table->foreignId('seco_frio_id')->constrained()->onDelete('cascade');
            $table->foreignId('pasillo_id')->constrained()->onDelete('cascade');
            $table->string('cbbs1');
            $table->char('cbbso1','255')->nullable();
            $table->string('cbbs2');
            $table->char('cbbso2','255')->nullable();
            $table->string('cbbs3');
            $table->char('cbbso3','255')->nullable();
            $table->string('cbbs4');
            $table->char('cbbso4','255')->nullable();
            $table->string('cbbs5');
            $table->char('cbbso5','255')->nullable();
            $table->string('cbbs6');
            $table->char('cbbso6','255')->nullable();
            $table->string('cbbs7');
            $table->char('cbbso7','255')->nullable();
            $table->string('cbbs8');
            $table->char('cbbso8','255')->nullable();
            $table->string('cbbs9');
            $table->char('cbbso9','255')->nullable();
            $table->string('cbbs10');
            $table->char('cbbso10','255')->nullable();
            $table->string('cbbs11');
            $table->char('cbbso11','255')->nullable();
            $table->string('cbbs12');
            $table->char('cbbso12','255')->nullable();
            $table->string('cbbs13');
            $table->char('cbbso13','255')->nullable();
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
        Schema::dropIfExists('chcklt_cuartobaterias');
    }
};
