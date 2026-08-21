<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Marcas", description: "Cadastro de Marcas de Produtos")]
class MarcaController extends Controller
{
    #[OA\Get(
        path: "/api/marcas",
        summary: "Lista marcas com filtros",
        tags: ["Marcas"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codMarca", in: "query", description: "Código da Marca", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    public function index(Request $request)
    {
        $query = DB::table('marcas');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codMarca')) {
            $query->where('codMarca', $request->codMarca);
        }

        return response()->json($query->limit(100)->get());
    }
    #[OA\Post(
        path: "/api/marcas",
        summary: "Cria ou atualiza uma marca (Upsert)",
        tags: ["Marcas"],
        security: [["bearerAuth" => []]], 
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codMarca", "nome"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 100),
                    new OA\Property(property: "codMarca", type: "string", example: "M01"),
                    new OA\Property(property: "codLinha", type: "string", example: "L01"),
                    new OA\Property(property: "codDecoracao", type: "string", example: "D01"),
                    new OA\Property(property: "nome", type: "string", example: "MARCA EXEMPLO")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso no processamento")]
    public function store(Request $request)
    {
        // 1. Filtra apenas as colunas que existem na tabela 'marcas'
        $colunasNoBanco = Schema::getColumnListing('marcas');
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // 2. Chave composta: Empresa + Marca
        $filtro = [
            'codEmpresa' => $request->codEmpresa,
            'codMarca'   => $request->codMarca
        ];

        try {
            // 3. Upsert
            $existe = DB::table('marcas')->where($filtro)->exists();

            if ($existe) {
                DB::table('marcas')->where($filtro)->update($dadosParaSalvar);
                $msg = "Marca atualizada";
            } else {
                DB::table('marcas')->insert($dadosParaSalvar);
                $msg = "Marca criada";
            }

            return response()->json(['status' => 'sucesso', 'message' => $msg], 200);

        } catch (\Exception $e) {
            \Log::error("Erro Integração Marcas: " . $e->getMessage());
            return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
        }
    }
}