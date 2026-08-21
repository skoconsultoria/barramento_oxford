<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Vínculos: Representantes x Clientes", description: "Consulta de visualização (View) da carteira de clientes por representante")]
class RepresentanteClienteController extends Controller
{
    #[OA\Get(
        path: "/api/representantes-clientes",
        summary: "Consulta a carteira de clientes dos representantes",
        description: "Retorna os dados da view representantes_clientes com base na empresa e no representante.",
        tags: ["Representantes x Clientes"],
        security: [["bearerAuth" => []]], 
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codRepres", in: "query", description: "Código do Representante", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(
        response: 200, 
        description: "Lista de vínculos encontrada",
        content: new OA\JsonContent(
            type: "array", 
            items: new OA\Items()
        )
    )]
    public function index(Request $request)
    {
        $query = DB::table('representantes_clientes');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codRepres')) {
            $query->where('codRepres', $request->codRepres);
        }

        // Retorna a carteira limitada para evitar estouro de memória em representantes grandes
        return response()->json($query->limit(500)->get());
    }
}