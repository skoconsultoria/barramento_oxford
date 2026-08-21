<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait DatabaseMetadata
{
    /**
     * Retorna apenas colunas que possuem comentário no MySQL.
     */
    public function getTableMetadata($table)
    {
        // SHOW FULL COLUMNS é necessário para ler a coluna 'Comment'
        $columns = DB::select("SHOW FULL COLUMNS FROM {$table}");
        
        $mapping = [];
        foreach ($columns as $column) {
            // SÓ adiciona ao array se houver um comentário definido no banco
            if (!empty($column->Comment)) {
                $mapping[$column->Field] = $column->Comment;
            }
        }

        return $mapping;
    }
}