<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Estoque", description: "Gerenciamento dinâmico de saldo de estoque centralizado")]
class EstoqueController extends Controller
{
    #[OA\Post(
        path: "/api/estoque-centralizado",
        summary: "Sincronização de Estoque Centralizado Dinâmico (UpInsert)",
        security: [["bearerAuth" => []]],
        description: "Insere ou atualiza registros na tabela estoque_centralizado dinamicamente usando chaves compostas.",
        tags: ["Estoque"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["codEmpresa", "codigoProduto", "deposito", "localizacao"],
            properties: [
                new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                new OA\Property(property: "codProduto", type: "string", example: "PROD-99823"),
                new OA\Property(property: "deposito", type: "string", example: "DEP01"),
                new OA\Property(property: "localizacao", type: "string", example: "LOC01")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Estoque sincronizado com sucesso",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Estoque processado")
            ]
        )
    )]
    #[OA\Response(response: 400, description: "Chaves obrigatórias ausentes")]
    #[OA\Response(response: 500, description: "Erro operacional no banco de dados")]
    public function store(Request $request)
    {
        // 1. Validação estrita das chaves compostas na requisição
        if (!$request->filled('codEmpresa') || !$request->filled('codProduto') || !$request->filled('deposito') || !$request->filled('localizacao') ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Os campos chaves (codEmpresa, codProduto, deposito, localizacao) não podem ser vazios.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $chaves = [
                'codEmpresa'    => $request->codEmpresa,
                'codProduto' => $request->codProduto,
                'deposito'      => $request->deposito,
                'localizacao' => $request->localizacao, 
            ];

            // 2. Captura todos os campos enviados dinamicamente no JSON
            $dadosPayload = $request->all();

            // 3. Verifica se o registro já existe no banco usando o índice composto
            $registroExiste = DB::table('estoque_centralizado')
                ->where('codEmpresa', $chaves['codEmpresa'])
                ->where('codProduto', $chaves['codProduto'])
                ->where('deposito', $chaves['deposito'])
                ->where('localizacao', $chaves['localizacao'])
                ->exists();

            if ($registroExiste) {
                // Remove as chaves do update para evitar reescrita de índice desnecessária
                $dadosUpdate = $request->except(['codEmpresa', 'codProduto', 'deposito', 'localizacao']);
                
                // Executa o UPDATE dinâmico se houver dados para atualizar
                if (!empty($dadosUpdate)) {
                    DB::table('estoque_centralizado')
                        ->where('codEmpresa', $chaves['codEmpresa'])
                        ->where('codProduto', $chaves['codProduto'])
                        ->where('deposito', $chaves['deposito'])
                        ->where('localizacao', $chaves['localizacao'])  
                        ->update($dadosUpdate);
                }
            } else {
                // Executa o INSERT dinâmico com todo o payload recebido
                DB::table('estoque_centralizado')->insert($dadosPayload);
            }

            DB::commit();
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Estoque processado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'error', 
                'message' => 'Falha na sincronização dinâmica de estoque',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}