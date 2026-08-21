<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AuditaIntegracao;

class PedidoDetalhado extends Model
{
    use AuditaIntegracao;

    protected $table = 'pedidos_detalhado';
    
    // Usamos o codPedido como PK nominal para a Trait de Auditoria
    protected $primaryKey = 'codPedido'; 
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false; 
    protected $guarded = [];

    /**
     * Helper para busca rápida pela chave tripla
     */
    public static function findByTripleKey($codEmpresa, $codPedido, $origem)
    {
        return self::where('codEmpresa', $codEmpresa)
                   ->where('codPedido', $codPedido)
                   ->where('origem', $origem)
                   ->first();
    }
}