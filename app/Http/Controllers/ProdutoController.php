<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        // Iniciamos a query na tabela 'produtos' com os nomes das colunas informados
        $query = DB::table('produtos')
            ->select('codReferencia', 'descricao', 'nomeMarca', 'nomeLinha', 'nomeDecoracao');

        // Filtro por Código de Referência
        if ($request->filled('codReferencia')) {
            $query->where('codReferencia', 'like', trim($request->codReferencia) . '%');
        }

        // Filtro por Descrição
        if ($request->filled('descricao')) {
            $query->where('descricao', 'like', '%' . $request->descricao . '%');
        }

        // Paginação de 15 itens por vez
        $produtos = $query->paginate(15);

        return view('pages.produtos.index', compact('produtos'));
    }
}