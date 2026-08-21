<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Clientes", description: "Gerenciamento de integração de clientes")]
class ClienteController extends Controller
{
    #[OA\Get(
        path: "/api/clientes",
        summary: "Consulta de Clientes",
        security: [["bearerAuth" => []]],
        description: "Retorna clientes filtrados por Empresa e Origem (obrigatórios). Pode-se filtrar também por Código, CPF/CNPJ ou Status de Integração. Suporta paginação para grandes volumes de dados.",
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", required: true, schema: new OA\Schema(type: "string"), description: "Código da Empresa"),
            new OA\Parameter(name: "origem", in: "query", required: true, schema: new OA\Schema(type: "string"), description: "Origem dos dados (Ex: ERP)"),
            new OA\Parameter(name: "codCliente", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "cpfCnpj", in: "query", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "statusIntegracao", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filtro opcional pelo status da integração"),
            new OA\Parameter(
                name: "page", 
                in: "query", 
                required: false, 
                description: "Número da página atual", 
                schema: new OA\Schema(type: "integer", default: 1)
            ),
            new OA\Parameter(
                name: "per_page", 
                in: "query", 
                required: false, 
                description: "Quantidade de registros por página (Máx: 500)", 
                schema: new OA\Schema(type: "integer", default: 100)
            )
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    #[OA\Response(response: 400, description: "Parâmetros obrigatórios ausentes")]
    #[OA\Response(response: 500, description: "Erro interno no servidor")]
    public function index(Request $request)
    {
        // 1. Validação de presença dos filtros de contexto obrigatórios
        if (!$request->filled('codEmpresa') || !$request->filled('origem')) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'Os campos codEmpresa e origem são obrigatórios para realizar a consulta.'
            ], 400);
        }

        try {
            $query = Cliente::query();

            // 2. Aplicação dos Filtros Obrigatórios com limpeza de espaços
            $query->where('codEmpresa', trim($request->codEmpresa))
                  ->where('origem', trim($request->origem));

            // 3. Filtros Opcionais de Identificação
            if ($request->filled('codCliente')) {
                $query->where('codCliente', trim($request->codCliente));
            }

            if ($request->filled('cpfCnpj')) {
                $query->where('cpfCnpj', trim($request->cpfCnpj));
            }

            // NOVO FILTRO: Status da Integração (Opcional)
            if ($request->filled('statusIntegracao')) {
                $query->where('statusIntegracao', trim($request->statusIntegracao));
            }

            // 4. Configuração da Paginação Dinâmica
            $perPage = (int) $request->get('per_page', 100);
            
            // Limitador de segurança para evitar sobrecarga no banco
            if ($perPage > 500) {
                $perPage = 500;
            }

            // Executa a paginação (SELECT + COUNT)
            $dados = $query->paginate($perPage);

            // 5. Retorno formatado
            return response()->json([
                'status' => 'sucesso',
                'data' => $dados 
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro na consulta de clientes (API): " . $e->getMessage());

            return response()->json([
                'status' => 'erro',
                'message' => 'Ocorreu um erro ao processar a consulta de grande volume.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Post(
        path: "/api/clientes",
        summary: "Sincronização de Cliente (Upsert)",
        description: "Envia os dados do cliente. O sistema mapeia automaticamente as colunas enviadas.",
        security: [["bearerAuth" => []]],
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(
                name: "X-Bypass-Audit",
                in: "header",
                required: false,
                description: "Envie 'true' para desativar temporariamente a auditoria de logs durante cargas massivas.",
                schema: new OA\Schema(type: "string", default: "false")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codCliente"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                    new OA\Property(property: "codCliente", type: "string", example: "C12345"),
                    new OA\Property(property: "outros_campos", type: "string", description: "Aceita qualquer coluna da tabela clientes")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Processado")]
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // Mapeamento dinâmico de colunas
            $colunasClientes = Schema::getColumnListing('clientes');
            $dadosCliente = $request->only($colunasClientes);

            // Verifica se foi solicitado o bypass da auditoria pelo Header da requisição
            $bypassAudit = filter_var($request->header('X-Bypass-Audit'), FILTER_VALIDATE_BOOLEAN);

            if ($bypassAudit) {
                // Cenário A: Se sua auditoria roda via Observers ou Eventos do Eloquent
                $cliente = Cliente::withoutEvents(function () use ($request, $dadosCliente) {
                    
                    // Nota: Se você usa o pacote owen-it/laravel-auditing, 
                    // descomente a linha abaixo e comente o wrapper 'withoutEvents'
                    // Cliente::disableAuditing();

                    return Cliente::updateOrCreate(
                        [
                            'codEmpresa' => $request->codEmpresa,
                            'codCliente' => $request->codCliente
                        ],
                        $dadosCliente
                    );
                });
            } else {
                // Fluxo Normal com Auditoria Ativa
                $cliente = Cliente::updateOrCreate(
                    [
                        'codEmpresa' => $request->codEmpresa,
                        'codCliente' => $request->codCliente
                    ],
                    $dadosCliente
                );
            }

            DB::commit();

            $msg = $cliente->wasRecentlyCreated ? "Cliente criado" : "Cliente atualizado";
            
            return response()->json([
                'status' => 'sucesso', 
                'message' => $msg
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro Integração Cliente API: " . $e->getMessage());
            return response()->json([
                'status' => 'erro', 
                'message' => 'Erro interno ao processar',
                'debug' => $e->getMessage()
            ], 500);
        }
    }
}