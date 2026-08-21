<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Condições de Venda", description: "Gerenciamento das condições de pagamento e venda")]
class CondicaoVendaController extends Controller
{
    #[OA\Get(
        path: "/api/condicao-venda",
        summary: "Consulta Condições de Venda",
        description: "Retorna todas as condições de venda filtradas por empresa (codEmpresa obrigatório).",
        tags: ["Condições de Venda"],
        security: [["bearerAuth" => []]],// Exige autenticação Bearer no Swagger
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", required: true, schema: new OA\Schema(type: "string"), description: "Código da Empresa"),
            new OA\Parameter(name: "codPagamento", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Código da Condição de Pagamento")
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    public function index(Request $request)
    {
        // Validação obrigatória
        if (!$request->filled('codEmpresa')) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'O campo codEmpresa é obrigatório.'
            ], 400);
        }

        try {
            $query = DB::table('condicao_venda');

            // Filtro obrigatório
            $query->where('codEmpresa', trim($request->codEmpresa));

            // Filtro opcional
            if ($request->filled('codPagamento')) {
                $query->where('codPagamento', trim($request->codPagamento));
            }

            // Retorna todos os registros de uma vez
            $dados = $query->get();

            return response()->json([
                'status' => 'sucesso',
                'total' => $dados->count(),
                'data' => $dados
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro GET Condição Venda: " . $e->getMessage());
            return response()->json(['status' => 'erro', 'message' => 'Erro ao consultar dados'], 500);
        }
    }

    #[OA\Post(
        path: "/api/condicao-venda",
        summary: "Sincronização de Condição de Venda (Upsert)",
        description: "Envia os dados da condição. Utiliza codEmpresa e codPagamento como chave composta para atualizar ou criar.",
        tags: ["Condições de Venda"],
        security: [["bearerAuth" => []]], // Exige autenticação Bearer no Swagger
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codPagamento"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                    new OA\Property(property: "codPagamento", type: "string", example: "001"),
                    new OA\Property(property: "nome", type: "string", example: "001")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Processado")]
    public function store(Request $request)
    {
        if (!$request->filled('codEmpresa') || !$request->filled('codPagamento')) {
            return response()->json(['status' => 'erro', 'message' => 'codEmpresa e codPagamento são obrigatórios.'], 400);
        }

        try {
            DB::beginTransaction();

            // Mapeamento dinâmico de colunas
            $colunas = Schema::getColumnListing('condicao_venda');
            $dadosUpdate = $request->only($colunas);

            // Upsert baseado na chave composta informada
            DB::table('condicao_venda')->updateOrInsert(
                [
                    'codEmpresa' => trim($request->codEmpresa),
                    'codPagamento' => trim($request->codPagamento)
                ],
                $dadosUpdate
            );

            DB::commit();

            return response()->json([
                'status' => 'sucesso', 
                'message' => 'Condição de venda processada com sucesso.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro POST Condição Venda: " . $e->getMessage());
            return response()->json(['status' => 'erro', 'message' => 'Erro interno ao sincronizar'], 500);
        }
    }
}