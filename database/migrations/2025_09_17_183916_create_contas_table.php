<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
     
    public function up()
    {
        Schema::create('contas', function (Blueprint $table) {
            $table->string('idConta', 14)->primary();
            $table->foreignId('idUsuario')->constrained('users', 'id')->onDelete('cascade');
            $table->char('tipoDocumento', 1)->nullable(); // 1=CPF, 2=CNPJ
            $table->string('nome', 255);
            $table->string('fantasia', 255);
            $table->integer('inscricaoMunicipal')->default(0);
            $table->string('inscricaoMobiliaria', 20)->nullable();
            $table->string('inscricaoImobiliaria', 30)->nullable();
            $table->string('codigoCartograficoImovel', 45)->nullable();
            $table->string('codigoImovel', 100)->nullable();
            $table->string('CEI', 45)->nullable();
            $table->string('logradouro', 60)->nullable();
            $table->string('numero', 60)->nullable();
            $table->string('complemento', 60)->nullable();
            $table->string('bairro', 60)->nullable();
            $table->string('cidade', 60)->nullable();
            $table->string('cep', 8)->nullable();
            $table->char('uf', 2)->nullable();
            $table->string('pais', 60)->nullable();
            $table->string('telefone', 60)->nullable();
            $table->string('recebimentoEmail', 60);
            $table->boolean('ativo')->default(false);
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
        Schema::dropIfExists('contas');
    }
}
