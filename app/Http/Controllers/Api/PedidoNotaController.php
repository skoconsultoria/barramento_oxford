<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Pedido notas", description: "Gerenciamento dinâmico de notas fiscais de pedidos")]
class PedidoNotaController extends Controller
{
    #[OA\Post(
        path: "/api/pedido-notas",
        summary: "Sincronização de Notas de Pedidos Dinâmico (UpInsert)",
        security: [["bearerAuth" => []]],
        description: "Insere ou atualiza registros na tabela pedidos_notas dinamicamente usando chaves compostas.",
        tags: ["Pedido notas"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["codEmpresa", "numeroNF"],
            properties: [
                new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                new OA\Property(property: "numeroNF", type: "string", example: "00015423")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Nota de pedido sincronizada com sucesso",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Nota de pedido processada")
            ]
        )
    )]
    #[OA\Response(response: 400, description: "Chaves obrigatórias ausentes")]
    #[OA\Response(response: 500, description: "Erro operacional no banco de dados")]
    public function store(Request $request)
    {
        // 1. Validação das chaves compostas
        if (!$request->filled('codEmpresa') || !$request->filled('numeroNF')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Os campos chaves (codEmpresa e numeroNF) não podem ser vazios.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $chaves = [
                'codEmpresa' => $request->codEmpresa,
                'numeroNF'   => $request->numeroNF,
            ];

            // 2. Captura todo o payload enviado dinamicamente
            $dadosPayload = $request->all();

            // 3. Verifica se o registro já existe pelo índice composto na tabela correta: pedidos_notas
            $registroExiste = DB::table('pedidos_notas')
                ->where('codEmpresa', $chaves['codEmpresa'])
                ->where('numeroNF', $chaves['numeroNF'])
                ->exists();

            if ($registroExiste) {
                // Remove as chaves para evitar reescrita desnecessária de índices
                $dadosUpdate = $request->except(['codEmpresa', 'numeroNF']);
                
                // Executa o UPDATE dinâmico se houver dados adicionais no payload
                if (!empty($dadosUpdate)) {
                    DB::table('pedidos_notas')
                        ->where('codEmpresa', $chaves['codEmpresa'])
                        ->where('numeroNF', $chaves['numeroNF'])
                        ->update($dadosUpdate);
                }
            } else {
                // Executa o INSERT dinâmico com tudo o que foi enviado
                DB::table('pedidos_notas')->insert($dadosPayload);
            }

            DB::commit();
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Nota de pedido processada com sucesso'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'error', 
                'message' => 'Falha na sincronização dinâmica de notas de pedidos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/pedido-notas",
        summary: "Listagem / Busca de Notas de Pedidos",
        description: "Retorna todas as notas de pedidos cadastradas. Se passados os parâmetros codEmpresa e numeroNF, retorna um registro específico.",
        tags: ["Pedido notas"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa para filtro específico", required: false, schema: new OA\Schema(type: "string")),
     OA\Parameter(name: "numeroNF", in: "query", description: "Número da NF para filtro específico", required: false, schema: new OA\Schema(type: "string"))]
    #[OA\Response(
        response: 200,
        description: "Sucesso no retorno dos dados",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "data", type: "array", items: new OA\Items(type: "object"))
            ]
        )
    )]
    #[OA\Response(response: 500, description: "Erro operacional no banco de dados")]
    public function index(Request $request)
    {
        try {
            // Ajustado para consultar a tabela correta: pedidos_notas
            $query = DB::table('pedidos_notas');

            // Se passar os filtros da chave composta, busca o registro exato
            if ($request->filled('codEmpresa') && $request->filled('numeroNF')) {
                $registro = $query->where('codEmpresa', $request->codEmpresa)
                                  ->where('numeroNF', $request->numeroNF)
                                  ->first();

                if (!$registro) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Nota de pedido não encontrada.'
                    ], 404);
                }

                return response()->json([
                    'status' => 'success',
                    'data' => $registro
                ], 200);
            }

            // Retorna a coleção completa (sem paginação)
            $registros = $query->get();

            return response()->json([
                'status' => 'success',
                'data' => $registros
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Falha ao consultar notas de pedidos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}