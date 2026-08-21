<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Tabela de Preços", description: "Gerenciamento das configurações de tabelas de preços")]
class TabelaPrecoController extends Controller
{
    #[OA\Get(
        path: "/api/tabela-preco",
        summary: "Lista configurações de tabelas com filtros",
        tags: ["Tabela de Preços"],
        security: [["bearerAuth" => []]], 
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codTabela", in: "query", description: "Código da Tabela", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    #[OA\Response(response: 401, description: "Não autorizado")]
    public function index(Request $request)
    {
        $query = DB::table('tabela_preco');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codTabela')) {
            $query->where('codTabela', $request->codTabela);
        }

        if ($request->filled(['codEmpresa', 'codTabela'])) {
            $resultado = $query->first();
            return $resultado ? response()->json($resultado) : response()->json(['message' => 'Tabela não encontrada'], 404);
        }

        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/tabela-preco",
        summary: "Cria ou atualiza uma configuração de tabela",
        tags: ["Tabela de Preços"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 1),
                    new OA\Property(property: "codTabela", type: "string", example: "001"),
                    new OA\Property(property: "nome", type: "string", example: "Tabela Promocional")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    #[OA\Response(response: 400, description: "Dados inválidos")]
    public function store(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $tabela = 'tabela_preco'; 
        
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        $filtrosChave = [
            'codEmpresa' => $request->codEmpresa,
            'codTabela'  => $request->codTabela
        ];

        if (!$request->codEmpresa || !$request->codTabela) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'codEmpresa e codTabela são obrigatórios.'
            ], 400);
        }

        try {
            $registroExistente = DB::table($tabela)->where($filtrosChave)->exists();

            if ($registroExistente) {
                DB::table($tabela)->where($filtrosChave)->update($dadosParaSalvar);
                $acao = 'alterado';
                $msg  = "Tabela {$request->codTabela} (Empresa: {$request->codEmpresa}) atualizada.";
            } else {
                DB::table($tabela)->insert($dadosParaSalvar);
                $acao = 'criado';
                $msg  = "Tabela {$request->codTabela} (Empresa: {$request->codEmpresa}) criada.";
            }

            return response()->json([
                'status'  => 'sucesso', 
                'acao'    => $acao,
                'message' => $msg
            ], 200);

        } catch (\Exception $e) {
            \Log::error("Erro Integração {$tabela}: " . $e->getMessage());
            return response()->json([
                'status'  => 'erro', 
                'message' => 'Erro ao processar tabela de preço',
                'debug'   => $e->getMessage()
            ], 500);
        }
    }
}