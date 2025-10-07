<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArquivoConfiguracaosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arquivo_configuracoes', function (Blueprint $table) {
            $table->id('idRegistro');
            $table->string('idConta', 14);
            $table->foreignId('idRobo')->constrained('robos', 'idRobo')->onDelete('cascade');
            $table->foreignId('idUsuario')->constrained('users', 'id')->onDelete('cascade');
            $table->integer('periodoConsulta');
            $table->dateTime('dataUltimaConsulta')->nullable();
            $table->date('dataProximaConsulta')->nullable();
            $table->char('ativo', 1)->default('1');
            $table->timestamps();
    
            $table->foreign('idConta')->references('idConta')->on('contas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arquivo_configuracaos');
    }
}
