<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Decoracoes", description: "Cadastro de Decorações de Produtos")]
class DecoracaoController extends Controller
{
    #[OA\Get(
        path: "/api/decoracoes",
        summary: "Lista decorações com filtros",
        tags: ["Decoracoes"], 
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codDecoracao", in: "query", description: "Código da Decoração", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    public function index(Request $request)
    {
        $query = DB::table('decoracoes');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codDecoracao')) {
            $query->where('codDecoracao', $request->codDecoracao);
        }

        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/decoracoes",
        summary: "Cria ou atualiza uma decoração (Upsert)",
        tags: ["Decoracoes"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codMarca", "codDecoracao", "nome"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 100),
                    new OA\Property(property: "codMarca", type: "string", example: "M01"),
                    new OA\Property(property: "codLinha", type: "string", example: "L01"),
                    new OA\Property(property: "codDecoracao", type: "string", example: "D01"),
                    new OA\Property(property: "nome", type: "string", example: "FOSCO ACETINADO")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso no processamento")]
    public function store(Request $request)
    {
        $tabela = 'decoracoes';

        // 1. Filtra apenas as colunas que existem na tabela
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // 2. Chave composta para validação e Upsert
        $filtro = [
            'codEmpresa'   => $request->codEmpresa,
            'codMarca'     => $request->codMarca,
            'codDecoracao' => $request->codDecoracao
        ];

        try {
            // Verifica obrigatoriedade dos campos de chave
            if (!$request->codEmpresa || !$request->codMarca || !$request->codDecoracao) {
                return response()->json([
                    'status' => 'erro', 
                    'message' => 'Campos de chave (codEmpresa, codMarca, codDecoracao) são obrigatórios.'
                ], 400);
            }

            // 3. Executa o Upsert (Update or Insert)
            // Usando updateOrInsert para simplificar a lógica de 'if exists'
            DB::table($tabela)->updateOrInsert($filtro, $dadosParaSalvar);

            return response()->json([
                'status'  => 'sucesso', 
                'message' => "Decoração {$request->codDecoracao} processada com sucesso."
            ], 200);

        } catch (\Exception $e) {
            \Log::error("Erro Integração Decorações: " . $e->getMessage());
            return response()->json([
                'status'  => 'erro', 
                'message' => 'Erro interno ao processar decoração.',
                'debug'   => $e->getMessage()
            ], 500);
        }
    }
}