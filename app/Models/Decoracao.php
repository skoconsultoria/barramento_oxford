<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Decoracao extends Model
{
    protected $table = 'decoracoes';

    /**
     * O Laravel não suporta chaves primárias compostas nativamente para 
     * operações como ->find(). Por isso, removemos a definição de primaryKey
     * ou deixamos como null para evitar comportamentos inesperados.
     */
    protected $primaryKey = null; 
    
    // Como a chave é composta, não existe auto-incremento
    public $incrementing = false;

    // Se as chaves forem strings no banco, mantenha como string
    protected $keyType = 'string'; 

    // Permite preenchimento em massa de todos os campos
    protected $guarded = [];

    // Como você provavelmente está controlando isso pelo ERP (AX), 
    // costuma-se deixar como false
    public $timestamps = false;

    /**
     * Opcional: Se você precisar usar métodos como Decoracao::find(),
     * você terá que sobrescrever ou criar um método customizado, 
     * pois o find() padrão só aceita um argumento.
     */
    public static function findComposite($codEmpresa, $codMarca, $codLinha, $codDecoracao)
    {
        return self::where('codEmpresa', $codEmpresa)
                   ->where('codMarca', $codMarca)
                   ->where('codLinha', $codLinha)
                   ->where('codDecoracao', $codDecoracao)   
                   ->first();
    }
}