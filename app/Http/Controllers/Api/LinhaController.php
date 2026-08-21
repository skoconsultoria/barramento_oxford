<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Linhas", description: "Cadastro de Linhas de Produtos")]
class LinhaController extends Controller
{
    #[OA\Get(
        path: "/api/linhas",
        summary: "Lista linhas com filtros",
        tags: ["Linhas"], 
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codLinha", in: "query", description: "Código da Linha", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    public function index(Request $request)
    {
        $query = DB::table('linhas');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codLinha')) {
            $query->where('codLinha', $request->codLinha);
        }

        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/linhas",
        summary: "Cria ou atualiza uma linha (Upsert)",
        tags: ["Linhas"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codLinha", "nome"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 100),
                    new OA\Property(property: "codMarca", type: "string", example: "M01"),
                    new OA\Property(property: "codLinha", type: "string", example: "L01"),
                    new OA\Property(property: "nome", type: "string", example: "LINHA PREMIUM")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso no processamento")]
    public function store(Request $request)
    {
        // 1. Filtra apenas as colunas que existem na tabela 'linhas'
        $colunasNoBanco = Schema::getColumnListing('linhas');
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // 2. Chave composta tripla: Empresa + Marca + Linha
        // Essencial para garantir que a linha pertença à marca correta
        $filtro = [
            'codEmpresa' => $request->codEmpresa,
            'codMarca'   => $request->codMarca,
            'codLinha'   => $request->codLinha
        ];

        try {
            // Verifica se os campos da chave foram enviados
            if (!$request->codEmpresa || !$request->codMarca || !$request->codLinha) {
                return response()->json([
                    'status' => 'erro', 
                    'message' => 'Campos de chave (codEmpresa, codMarca, codLinha) são obrigatórios.'
                ], 400);
            }

            // 3. Upsert baseado na chave tripla
            $existe = DB::table('linhas')->where($filtro)->exists();

            if ($existe) {
                DB::table('linhas')->where($filtro)->update($dadosParaSalvar);
                $msg = "Linha atualizada com sucesso";
            } else {
                DB::table('linhas')->insert($dadosParaSalvar);
                $msg = "Linha criada com sucesso";
            }

            return response()->json(['status' => 'sucesso', 'message' => $msg], 200);

        } catch (\Exception $e) {
            \Log::error("Erro Integração Linhas: " . $e->getMessage());
            return response()->json(['status' => 'erro', 'message' => $e->getMessage()], 500);
        }
    }
}