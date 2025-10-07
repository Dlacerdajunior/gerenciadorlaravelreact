<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conta extends Model
{
    protected $table = 'contas';
    protected $primaryKey = 'idConta';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idUsuario',
        'tipoDocumento',
        'nome',
        'fantasia',
        'inscricaoMunicipal',
        'inscricaoMobiliaria',
        'inscricaoImobiliaria',
        'codigoCartograficoImovel',
        'codigoImovel',
        'CEI',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'cep',
        'uf',
        'pais',
        'telefone',
        'recebimentoEmail',
        'ativo',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }

    public function configuracoes()
    {
        return $this->hasMany(ArquivoConfiguracao::class, 'idConta');
    }

    public function arquivos()
    {
        return $this->hasMany(Arquivo::class, 'idConta');
    }
}