<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AuditaIntegracao;

class PedidoItem extends Model
{
    use AuditaIntegracao;

    protected $table = 'pedidos_itens';
    
    // Para itens, o codReferencia identifica a linha do pedido
    protected $primaryKey = 'codReferencia'; 
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false; 
    protected $guarded = [];

    /**
     * Helper para buscar pela chave quádrupla
     */
    public static function findByItemKey($codEmpresa, $codPedido, $origem, $codReferencia)
    {
        return self::where('codEmpresa', $codEmpresa)
                   ->where('codPedido', $codPedido)
                   ->where('origem', $origem)
                   ->where('codReferencia', $codReferencia)
                   ->first();
    }
}