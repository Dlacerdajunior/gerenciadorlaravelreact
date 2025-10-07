<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRobosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('robos', function (Blueprint $table) {
            $table->id('idRobo');
            $table->string('nomeRobo', 50);
            $table->string('observacao', 250);
            $table->char('ambitoRobo', 1); // 1=Municipal, 2=Estadual, 3=Federal
            $table->string('arquivoRobo', 100);
            $table->integer('tipoRobo'); // 1=Shell, 2=Python
            $table->boolean('ativo')->default(true);
            $table->dateTime('dataInativacao')->nullable();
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
        Schema::dropIfExists('robos');
    }
}
