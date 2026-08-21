<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AuditaIntegracao;

class Cliente extends Model
{
    use AuditaIntegracao;

    protected $table = 'clientes';
    
    // Como a chave é composta, o Eloquent não consegue usar o $primaryKey sozinho
    // Para fins de Auditoria (log_id), vamos definir como o codCliente
    protected $primaryKey = 'codCliente'; 
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false; 
    protected $guarded = [];

    /**
     * Helper para buscar por chave composta
     */
    public static function findByCompositeKey($codEmpresa, $codCliente)
    {
        return self::where('codEmpresa', $codEmpresa)
                   ->where('codCliente', $codCliente)
                   ->first();
    }
}