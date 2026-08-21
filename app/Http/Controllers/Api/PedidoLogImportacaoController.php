<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Logs de Importação", description: "Gerenciamento de logs na tabela pedidos_log_importacao")]
class PedidoLogImportacaoController extends Controller
{
    #[OA\Post(
        path: "/api/pedidos/log-importacao",
        summary: "Registra log de importação de pedido",
        security: [["bearerAuth" => []]],
        tags: ["Logs de Importação"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["origem", "codPedido", "mensagem"],
            properties: [
                new OA\Property(property: "origem", type: "string", example: "GEOVENDAS"),
                new OA\Property(property: "codPedido", type: "string", example: "GEOFV-20"),
                new OA\Property(property: "pedido_UUID", type: "string", example: "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d", nullable: true),
                new OA\Property(property: "mensagem", type: "string", example: "Processando!")
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: "Log registrado com sucesso em pedidos_log_importacao",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "status", type: "string", example: "success"),
                new OA\Property(property: "message", type: "string", example: "Log registrado com sucesso")
            ]
        )
    )]
    public function store(Request $request)
    {
        $request->validate([
            'origem'      => 'required|string',
            'codPedido'   => 'required|string',
            'pedido_UUID' => 'nullable|string',
            'mensagem'    => 'required|string',
        ]);

        try {
            DB::table('pedidos_log_importacao')->insert([
                'origem'      => $request->origem,
                'codPedido'   => $request->codPedido,
                'pedido_UUID' => $request->pedido_UUID,
                'mensagem'    => $request->mensagem,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Log registrado com sucesso'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erro ao gravar log na tabela pedidos_log_importacao',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}