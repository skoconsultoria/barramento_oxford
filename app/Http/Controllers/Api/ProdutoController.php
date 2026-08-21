<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Produtos", description: "Gerenciamento dinâmico de produtos")]
class ProdutoController extends Controller
{
    #[OA\Get(
        path: "/api/produtos",
        summary: "Lista produtos com filtros",
        tags: ["Produtos"], 
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "codReferencia",
                in: "query",
                description: "Filtrar por Código de Referência",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "descricao",
                in: "query",
                description: "Filtrar por Descrição",
                required: false,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Sucesso")
        ]
    )]
    public function index(Request $request)
    {
        $query = DB::table('produtos');

        if ($request->filled('codReferencia')) {
            $query->where('codReferencia', 'like', '%' . $request->codReferencia . '%');
        }
        if ($request->filled('descricao')) {
            $query->where('descricao', 'like', '%' . $request->descricao . '%');
        }

        return response()->json($query->limit(50)->get());
    }

    #[OA\Post(
        path: "/api/produtos",
        summary: "Upsert dinâmico de Produtos",
        tags: ["Produtos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codReferencia"],
                example: [
                    "codReferencia" => "REF-ABC",
                    "codMarca" => "06",
                    "peso" => 8
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Processado com sucesso"),
            new OA\Response(response: 400, description: "Erro nos dados")
        ]
    )]
    public function store(Request $request)
    {
        $tabela = 'produtos';
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        $filtrosChave = [
            'codReferencia' => $request->codReferencia
        ];

        if (!$request->codReferencia) {
            return response()->json(['status' => 'erro', 'message' => 'codReferencia é obrigatorios.'], 400);
        }

        try {
            DB::table($tabela)->updateOrInsert($filtrosChave, $dadosParaSalvar);
            return response()->json(['status' => 'sucesso', 'message' => "Produto {$request->codReferencia} processado."]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
        }
    }
}