<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Tipos venda", description: "Gerenciamento dinâmico de tipos de venda")]
class TipoVendaController extends Controller
{
    #[OA\Post(
        path: "/api/tipos-venda",
        summary: "Sincronização de Tipos de Venda Dinâmico (UpInsert)",
        description: "Insere ou atualiza registros na tabela tipos_venda dinamicamente usando chaves compostas.",
        tags: ["Tipos venda"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["codEmpresa", "codTipoVenda"],
            properties: [
                new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                new OA\Property(property: "codTipoVenda", type: "string", example: "VDA_VISTA")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Tipo de venda sincronizado com sucesso",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Tipo de venda processado")
            ]
        )
    )]
    #[OA\Response(response: 400, description: "Chaves obrigatórias ausentes")]
    #[OA\Response(response: 500, description: "Erro operacional no banco de dados")]
    public function store(Request $request)
    {
        // 1. Validação das chaves compostas
        if (!$request->filled('codEmpresa') || !$request->filled('codTipoVenda')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Os campos chaves (codEmpresa e codTipoVenda) não podem ser vazios.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $chaves = [
                'codEmpresa'   => $request->codEmpresa,
                'codTipoVenda' => $request->codTipoVenda,
            ];

            // 2. Captura todo o payload enviado dinamicamente
            $dadosPayload = $request->all();

            // 3. Verifica se o registro já existe
            $registroExiste = DB::table('tipos_venda')
                ->where('codEmpresa', $chaves['codEmpresa'])
                ->where('codTipoVenda', $chaves['codTipoVenda'])
                ->exists();

            if ($registroExiste) {
                // Remove as chaves para evitar reescrita desnecessária de índices
                $dadosUpdate = $request->except(['codEmpresa', 'codTipoVenda']);
                
                // Executa o UPDATE dinâmico se houver dados para atualizar
                if (!empty($dadosUpdate)) {
                    DB::table('tipos_venda')
                        ->where('codEmpresa', $chaves['codEmpresa'])
                        ->where('codTipoVenda', $chaves['codTipoVenda'])
                        ->update($dadosUpdate);
                }
            } else {
                // Executa o INSERT dinâmico com todo o payload recebido
                DB::table('tipos_venda')->insert($dadosPayload);
            }

            DB::commit();
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Tipo de venda processado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'error', 
                'message' => 'Falha na sincronização dinâmica de tipos de venda',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/tipos-venda",
        summary: "Listagem / Busca de Tipos de Venda",
        description: "Retorna todos os tipos de venda cadastrados. Se passados os parâmetros codEmpresa e codTipoVenda, retorna um registro específico.",
        tags: ["Tipos venda"]
    )]
    #[OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa para filtro específico", required: false, schema: new OA\Schema(type: "string")),
     OA\Parameter(name: "codTipoVenda", in: "query", description: "Código do Tipo de Venda para filtro específico", required: false, schema: new OA\Schema(type: "string"))]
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
            $query = DB::table('tipos_venda');

            // Se passar os filtros da chave composta, busca o registro exato
            if ($request->filled('codEmpresa') && $request->filled('codTipoVenda')) {
                $registro = $query->where('codEmpresa', $request->codEmpresa)
                                  ->where('codTipoVenda', $request->codTipoVenda)
                                  ->first();

                if (!$registro) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Tipo de venda não encontrado.'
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
                'message' => 'Falha ao consultar tipos de venda',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}