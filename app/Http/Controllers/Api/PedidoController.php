<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PedidoCapa;
use App\Models\PedidoDetalhado;
use App\Models\PedidoItem;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Pedidos", description: "Gerenciamento dinâmico de pedidos")]
class PedidoController extends Controller
{
    #[OA\Post(
        path: "/api/pedidos",
        summary: "Sincronização de Pedido Completo (UpInsert)",
        security: [["bearerAuth" => []]],
        tags: ["Pedidos"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["codEmpresa", "codPedido", "origem"],
            properties: [
                new OA\Property(property: "codEmpresa", type: "string", example: "100"),
                new OA\Property(property: "codPedido", type: "string", example: "PV2026-001"),
                new OA\Property(property: "origem", type: "string", example: "AX"),
                new OA\Property(
                    property: "detalhado",
                    type: "object",
                    properties: [
                        new OA\Property(property: "observacao", type: "string", example: "Entrega urgente")
                    ]
                ),
                new OA\Property(
                    property: "itens",
                    type: "array",
                    items: new OA\Items(
                        required: ["codReferencia"],
                        properties: [
                            new OA\Property(property: "codReferencia", type: "string", example: "REF001")
                        ]
                    )
                )
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Sucesso",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Pedido processado")
            ]
        )
    )]
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $chavesIdentificadoras = [
                'codEmpresa' => $request->codEmpresa,
                'codPedido'  => $request->codPedido,
                'origem'     => $request->origem,
            ];

            PedidoCapa::updateOrCreate($chavesIdentificadoras, $request->except(['itens', 'detalhado']));

            if ($request->has('detalhado')) {
                PedidoDetalhado::updateOrCreate($chavesIdentificadoras, $request->input('detalhado'));
            }

            if ($request->has('itens') && is_array($request->itens)) {
                foreach ($request->itens as $item) {
                    PedidoItem::updateOrCreate(
                        array_merge($chavesIdentificadoras, ['codReferencia' => $item['codReferencia']]),
                        $item
                    );
                }
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Processado com sucesso'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    
    #[OA\Get(
        path: "/api/pedidos",
        summary: "Consulta de Pedidos por Empresa e Origem",
        security: [["bearerAuth" => []]],
        description: "Retorna os pedidos filtrados obrigatoriamente por Empresa e Origem. Filtros de Pedido e Referência são opcionais.",
        tags: ["Pedidos"],
        parameters: [
            new OA\Parameter(
                name: "origem",
                in: "query",
                description: "Origem do Pedido (Obrigatório)",
                required: true,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "codEmpresa",
                in: "query",
                description: "Código da Empresa (Obrigatório)",
                required: true,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "codPedido",
                in: "query",
                description: "Código do pedido (Opcional)",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "codReferencia",
                in: "query",
                description: "Código de referência do item (Opcional)",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "statusIntegracao",
                in: "query",
                description: "Status de integração (Opcional)",
                required: false,
                schema: new OA\Schema(type: "string")
            )
        ]
    )]
    #[OA\Response(response: 200, description: "Lista de pedidos retornada")]
    #[OA\Response(response: 400, description: "Parâmetros obrigatórios ausentes")]
    public function index(Request $request)
    {
        // 1. Validação dos campos que agora são obrigatórios
        if (!$request->filled('codEmpresa') || !$request->filled('origem')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Os campos codEmpresa e origem são obrigatórios para a consulta.'
            ], 400);
        }

        try {
            // Iniciamos a query já filtrando pelos campos obrigatórios
            $query = PedidoCapa::query()
                ->with(['detalhado', 'itens'])
                ->where('codEmpresa', $request->codEmpresa)
                ->where('origem', $request->origem);

            // 2. Filtros Opcionais (só entram na query se preenchidos)
            
            // Filtro por Código do Pedido
            if ($request->filled('codPedido')) {
                $query->where('codPedido', $request->codPedido);
            }

            // Filtro por Referência (Busca na tabela de itens)
            if ($request->filled('codReferencia')) {
                $query->whereHas('itens', function ($q) use ($request) {
                    $q->where('codReferencia', $request->codReferencia);
                });
            }

            // Filtro por Status de Integração
            if ($request->filled('statusIntegracao')) {
                $query->where('statusIntegracao', $request->statusIntegracao);
            }
            $resultado = $query->get();

            return response()->json([
                'status' => 'success',
                'count'  => $resultado->count(),
                'data'   => $resultado
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erro ao processar consulta no Barramento',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}