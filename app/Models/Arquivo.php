<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arquivo extends Model
{
    protected $table = 'arquivos';
    protected $primaryKey = 'idArquivo';

    protected $fillable = [
        'idConta',
        'idDocumento',
        'tipoArquivo',
        'statusCertidao',
        'statusMensagem',
        'excluido',
    ];

    public function conta()
    {
        return $this->belongsTo(Conta::class, 'idConta');
    }
}