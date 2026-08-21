<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait AuditaIntegracao
{
    protected static function bootAuditaIntegracao()
    {
        static::created(fn($model) => static::registrarLog($model, 'INSERT'));
        static::updated(fn($model) => static::registrarLog($model, 'UPDATE'));
        static::deleted(fn($model) => static::registrarLog($model, 'DELETE'));
    }

    protected static function registrarLog($model, $acao)
    {
        $depois = ($acao === 'UPDATE') ? $model->getChanges() : $model->getAttributes();
        $antes = ($acao === 'UPDATE') ? array_intersect_key($model->getOriginal(), $depois) : null;

        if ($acao === 'UPDATE' && empty($depois)) return;

        $nomeTabela = $model->getTable();
        $comentario = static::getTabelaComentario($nomeTabela);

        // Captura a origem se existir no model, senão deixa vazio
        $origem = $model->origem ?? null;

        // Para chaves compostas, montamos uma string identificadora clara
        $idComposto = $model->codEmpresa . ' | ' . $model->getKey();

        static::salvarNoBanco(
            $comentario ?? ucfirst($nomeTabela), 
            $idComposto, 
            $acao, 
            $antes, 
            $depois,
            $origem // Enviando o novo parâmetro
        );
    }

    private static function getTabelaComentario($tabela)
    {
        $resultado = DB::select("
            SELECT TABLE_COMMENT 
            FROM INFORMATION_SCHEMA.TABLES 
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
        ", [config('database.connections.mysql.database'), $tabela]);

        $comentario = $resultado[0]->TABLE_COMMENT ?? null;
        return ($comentario && $comentario !== 'VIEW') ? $comentario : null;
    }

    private static function salvarNoBanco($type, $id, $acao, $antes, $depois, $origem)
    {
        DB::table('auditoria_logs')->insert([
            'log_type'   => $type,
            'log_id'     => $id,
            'origem'     => $origem, // <--- Coluna nova na tabela de logs
            'acao'       => $acao,
            'antes'      => is_array($antes) ? json_encode($antes) : $antes,
            'depois'     => is_array($depois) ? json_encode($depois) : $depois,
            'usuario'    => Auth::user()->name ?? 'Integração',
            'ip'         => request()->ip(),
            'created_at' => now(),
        ]);
    }
}