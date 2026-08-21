<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AuditaIntegracao;

class PedidoCapa extends Model
{
    use AuditaIntegracao;

    protected $table = 'pedidos_capa';
    
    protected $primaryKey = 'codPedido'; 
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false; 
    protected $guarded = [];

    /**
     * Relacionamento com os dados detalhados (Chave Tripla)
     */
    public function detalhado()
    {
        // Vinculamos apenas pelo codPedido na query principal
        return $this->hasOne(PedidoDetalhado::class, 'codPedido', 'codPedido');
    }

    public function itens()
    {
        // Vinculamos apenas pelo codPedido na query principal
        return $this->hasMany(PedidoItem::class, 'codPedido', 'codPedido');
    }

    /**
     * Helper para buscar pela chave tripla (Empresa + Pedido + Origem)
     */
    public static function findByTripleKey($codEmpresa, $codPedido, $origem)
    {
        return self::where('codEmpresa', $codEmpresa)
                    ->where('codPedido', $codPedido)
                    ->where('origem', $origem)
                    ->first();
    }

    /**
     * Força a leitura do status direto dos atributos brutos do banco
     */
    public function getStatusIntegracapAttribute()
    {
        // Tenta ler com 'p' minúsculo, maiúsculo ou direto do array bruto
        return $this->attributes['statusIntegracap'] 
            ?? $this->attributes['statusIntegracao'] 
            ?? data_get($this->attributes, 'statusIntegracap') 
            ?? '---';
    }
}