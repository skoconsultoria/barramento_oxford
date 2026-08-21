<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Tabela de Preços x Produtos", description: "Vínculo de preços específicos de produtos em suas respectivas tabelas")]
class TabelaPrecoProdutoController extends Controller
{
    #[OA\Get(
        path: "/api/tabelas-preco-produtos",
        summary: "Lista preços dos produtos com filtros dinâmicos",
        tags: ["Tabela de Preços x Produtos"],
        security: [["bearerAuth" => []]], 
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codTabela", in: "query", description: "Código da Tabela", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "codProduto", in: "query", description: "Código do Produto", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Lista de preços encontrada")]
    public function index(Request $request)
    {
        $query = DB::table('tabela_preco_produto');

        // Filtros dinâmicos
        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codTabela')) {
            $query->where('codTabela', $request->codTabela);
        }

        if ($request->filled('codProduto')) {
            $query->where('codProduto', $request->codProduto);
        }

        // Se a chave tripla estiver completa, retorna o registro único
        if ($request->filled(['codEmpresa', 'codTabela', 'codProduto'])) {
            $resultado = $query->first();
            return $resultado 
                ? response()->json($resultado) 
                : response()->json(['message' => 'Preço não encontrado para esta combinação'], 404);
        }

        // Retorna os resultados limitados para não travar o navegador
        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/tabelas-preco-produtos",
        summary: "Cria ou atualiza o preço de um produto na tabela (Upsert)",
        tags: ["Tabela de Preços x Produtos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codTabela", "codProduto"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 1),
                    new OA\Property(property: "codTabela", type: "string", example: "001"),
                    new OA\Property(property: "codProduto", type: "string", example: "PROD-99")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso no processamento")]
    #[OA\Response(response: 400, description: "Dados obrigatórios ausentes")]
    #[OA\Response(response: 500, description: "Erro interno no servidor")]
    public function store(Request $request)
    {
        // Configurações para grandes cargas do Dynamics
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $tabela = 'tabela_preco_produto'; 
        
        // 1. Mapeia colunas e filtra dados
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // 2. Define a CHAVE TRIPLA (Empresa + Tabela + Produto)
        $filtrosChave = [
            'codEmpresa' => $request->codEmpresa,
            'codTabela'  => $request->codTabela,
            'codProduto' => $request->codProduto
        ];

        // Validação de segurança
        if (!$request->codEmpresa || !$request->codTabela || !$request->codProduto) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'codEmpresa, codTabela e codProduto são campos obrigatórios.'
            ], 400);
        }

        try {
            // 3. Verifica existência baseada na chave tripla
            $registroExistente = DB::table($tabela)
                ->where($filtrosChave)
                ->exists();

            if ($registroExistente) {
                // UPDATE
                DB::table($tabela)
                    ->where($filtrosChave)
                    ->update($dadosParaSalvar);
                
                $acao = 'alterado';
                $msg  = "Preço do Produto {$request->codProduto} na tabela {$request->codTabela} atualizado.";
            } else {
                // INSERT
                DB::table($tabela)->insert($dadosParaSalvar);
                
                $acao = 'criado';
                $msg  = "Preço do Produto {$request->codProduto} na tabela {$request->codTabela} criado.";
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
                'message' => 'Erro interno ao processar preço de produto',
                'debug'   => $e->getMessage()
            ], 500);
        }
    }
}