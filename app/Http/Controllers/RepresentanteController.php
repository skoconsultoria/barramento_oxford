<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepresentanteController extends Controller
{
    public function index(Request $request)
    {
        // O select deve usar o nome real da coluna: codRepres
        $query = DB::table('representantes')
            ->select('codEmpresa', 'codRepres', 'nome', 'dataIntegracao');

        // Filtro por Código (usando o nome correto da coluna no banco)
        if ($request->filled('codRepresentante')) {
            $query->where('codRepres', '=', trim($request->codRepresentante));
        }

        // Filtro por Nome
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        $representantes = $query->orderBy('dataIntegracao', 'desc')->paginate(15);

        return view('pages.representantes.index', compact('representantes'));
    }

    public function listarTabelas(Request $request, $codRepres)
    {
        // Teste 1: Buscar APENAS pelo representante, ignorando a empresa
        $tabelas = DB::table('tabela_preco_representante')
            ->where('codRepres', 'like', '%' . trim($codRepres) . '%')
            ->get();

        // Debug: Se vier vazio aqui, o problema é o nome da tabela ou o código do representante
        // dd($tabelas); 

        return view('pages.representantes.tabelas_lista', compact('tabelas', 'codRepres'));
    }
}