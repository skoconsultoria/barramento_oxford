<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoCapa;
use App\Traits\DatabaseMetadata;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class PedidoCapaController extends Controller
{
    use DatabaseMetadata;

    public function index(Request $request)
    {
        $query = PedidoCapa::query();

        // 1. Filtro por Código do Pedido (conforme input da View)
        if ($request->filled('codPedido')) {
            $query->where('codPedido', 'like', "%{$request->codPedido}%");
        }

        // 2. Filtro por Nome / Razão Social (conforme input da View)
        if ($request->filled('nomeCliente')) {
            $query->where('nomeCliente', 'like', "%{$request->nomeCliente}%");
        }

        // 3. Filtro por Origem (se selecionado no dropdown)
        if ($request->filled('origem')) {
            $query->where('origem', $request->origem);
        }

        // 4. Busca a lista de Origens únicas para o Select do topo
        $origens = PedidoCapa::distinct()->pluck('origem')->filter()->values();

        // 5. Paginação trazendo as colunas corretas (incluindo statusIntegracap)
        $pedidos = $query->select([
            'origem',
            'codEmpresa', 
            'codPedido', 
            'codCliente', 
            'statusIntegracao', // Corrigido com "p" no final para bater com o banco
            'nomeCliente', 
            "pedido_UUID",
            'dataAtualizacao'
        ])
        ->orderBy('dataAtualizacao', 'desc')
        ->paginate(15)
        ->withQueryString();

        return view('pages.pedidos.index', compact('pedidos', 'origens'));
    }

    /**
     * Exibe os logs de importação vinculados a um pedido específico
     */
    public function logs($origem, $codPedido)
    {
        // Busca os logs filtrando por origem e codPedido, ordenados pela data de forma decrescente
        $logs = DB::table('pedidos_log_importacao')
            ->where('origem', $origem)
            ->where('codPedido', $codPedido)
            ->orderBy('criado_em', 'desc')
            ->get();

        return view('pages.pedidos.logs', compact('logs', 'origem', 'codPedido'));
    }

    public function reprocessar(Request $request)
    {
        $request->validate([
            'origem'     => 'required|string',
            'codEmpresa' => 'required|string',
            'codPedido'  => 'required|string',
        ]);

        // 1. Monta o JSON exatamente como o middleware / API espera
        $payload = [
            'codEvento'  => 'reenvioPedido',
            'origem'     => $request->input('origem'),
            'codEmpresa' => (string) $request->input('codEmpresa'),
            'codPedido'  => (string) $request->input('codPedido'),
        ];

        // 2. Monta o endpoint concatenando o .env com a rota da API
        $baseUrl  = rtrim(config('services.geovendas.base_url') ?? env('GEOVENDAS_BASE_URL'), '/');
        $endpoint = $baseUrl . '/v1/pedidos/reprocessar';

        try {
            // 3. Dispara o POST com o JSON no body
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($endpoint, $payload);

            if ($response->successful()) {
                return redirect()->back()->with('success', "Pedido {$payload['codPedido']} enviado para reprocessamento com sucesso!");
            }

            return redirect()->back()->with('error', "Falha ao enviar o pedido {$payload['codPedido']}: HTTP " . $response->status());

        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Erro ao conectar com o serviço: " . $e->getMessage());
        }
    }
    
}