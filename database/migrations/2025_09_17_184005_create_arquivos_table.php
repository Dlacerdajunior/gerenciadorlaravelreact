<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArquivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arquivos', function (Blueprint $table) {
            $table->id('idArquivo');
            $table->string('idConta', 14);
            $table->string('idDocumento', 100); // ElasticSearch ID
            $table->string('tipoArquivo', 5); // PDF, TXT, HTML
            $table->char('statusCertidao', 1)->default('0'); // 0 a 4
            $table->string('statusMensagem', 255)->nullable();
            $table->char('excluido', 1)->default('0');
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
        Schema::dropIfExists('arquivos');
    }
}
