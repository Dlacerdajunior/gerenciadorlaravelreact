<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Robo extends Model
{
    protected $table = 'robos';
    protected $primaryKey = 'idRobo';
    public $incrementing = true;

    protected $fillable = [
        'nomeRobo',
        'observacao',
        'ambitoRobo',
        'arquivoRobo',
        'tipoRobo',
        'ativo',
        'dataInativacao',
    ];

    public function configuracoes()
    {
        return $this->hasMany(ArquivoConfiguracao::class, 'idRobo');
    }
}