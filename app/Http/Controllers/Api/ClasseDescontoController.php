<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Classes desconto", description: "Gerenciamento dinâmico de classes de desconto")]
class ClasseDescontoController extends Controller
{
    #[OA\Get(
        path: "/api/classes-desconto",
        summary: "Listagem / Busca de Classes de Desconto",
        description: "Retorna todas as classes de desconto. Se passados os parâmetros codEmpresa e codClasse, retorna um registro específico.",
        security: [["bearerAuth" => []]],
        tags: ["Classes desconto"]
    )]
    #[OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa para filtro específico", required: false, schema: new OA\Schema(type: "string")),
     OA\Parameter(name: "codClasse", in: "query", description: "Código da Classe para filtro específico", required: false, schema: new OA\Schema(type: "string"))]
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
            $query = DB::table('classes_desconto');

            // Se passar os filtros específicos da chave composta, busca o registro exato
            if ($request->filled('codEmpresa') && $request->filled('codClasse')) {
                $registro = $query->where('codEmpresa', $request->codEmpresa)
                                  ->where('codClasse', $request->codClasse)
                                  ->first();

                if (!$registro) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Classe de desconto não encontrada.'
                    ], 404);
                }

                return response()->json([
                    'status' => 'success',
                    'data' => $registro
                ], 200);
            }

            // Retorna todos os registros da tabela sem paginação
            $registros = $query->get();

            return response()->json([
                'status' => 'success',
                'data' => $registros
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Falha ao consultar classes de desconto',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    #[OA\Post(
        path: "/api/classes-desconto",
        summary: "Sincronização de Classes de Desconto Dinâmico (UpInsert)",
        description: "Insere ou atualiza registros na tabela classes_desconto dinamicamente usando chaves compostas.",
        security: [["bearerAuth" => []]],
        tags: ["Classes desconto"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["codEmpresa", "codClasse"],
            properties: [
                new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                new OA\Property(property: "codClasse", type: "string", example: "DESC_PRIME")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Classe de desconto sincronizada com sucesso",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Classe de desconto processada")
            ]
        )
    )]
    #[OA\Response(response: 400, description: "Chaves obrigatórias ausentes")]
    #[OA\Response(response: 500, description: "Erro operacional no banco de dados")]
    public function store(Request $request)
    {
        // 1. Validação estrita das chaves compostas
        if (!$request->filled('codEmpresa') || !$request->filled('codClasse')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Os campos chaves (codEmpresa e codClasse) não podem ser vazios.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $chaves = [
                'codEmpresa' => $request->codEmpresa,
                'codClasse'  => $request->codClasse,
            ];

            // 2. Captura todos os campos enviados no JSON
            $dadosPayload = $request->all();

            // 3. Verifica a existência do registro por meio do índice composto
            $registroExiste = DB::table('classes_desconto')
                ->where('codEmpresa', $chaves['codEmpresa'])
                ->where('codClasse', $chaves['codClasse'])
                ->exists();

            if ($registroExiste) {
                // Remove as chaves para evitar reescrita desnecessária de índices
                $dadosUpdate = $request->except(['codEmpresa', 'codClasse']);
                
                // Executa o UPDATE dinâmico se houver dados adicionais no payload
                if (!empty($dadosUpdate)) {
                    DB::table('classes_desconto')
                        ->where('codEmpresa', $chaves['codEmpresa'])
                        ->where('codClasse', $chaves['codClasse'])
                        ->update($dadosUpdate);
                }
            } else {
                // Executa o INSERT dinâmico com tudo o que foi enviado
                DB::table('classes_desconto')->insert($dadosPayload);
            }

            DB::commit();
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Classe de desconto processada com sucesso'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'error', 
                'message' => 'Falha na sincronização dinâmica de classes de desconto',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}