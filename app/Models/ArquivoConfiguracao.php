<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArquivoConfiguracao extends Model
{
    protected $table = 'arquivo_configuracoes';
    protected $primaryKey = 'idRegistro';

    protected $fillable = [
        'idConta',
        'idRobo',
        'idUsuario',
        'periodoConsulta',
        'dataUltimaConsulta',
        'dataProximaConsulta',
        'ativo',
    ];

    public function conta()
    {
        return $this->belongsTo(Conta::class, 'idConta');
    }

    public function robo()
    {
        return $this->belongsTo(Robo::class, 'idRobo');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }
}