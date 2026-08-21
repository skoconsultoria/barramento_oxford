<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Traits\DatabaseMetadata;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    use DatabaseMetadata;

    /**
     * Lista os clientes com paginação e filtros
     */
    public function index(Request $request)
    {
        $query = Cliente::query();

        // 1. Filtros de busca (Razão Social ou CNPJ)
        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function($q) use ($busca) {
                $q->where('razaoSocial', 'like', "%{$busca}%")
                ->orWhere('cnpj', 'like', "%{$busca}%");
            });
        }

        // 2. Filtro por Origem (se selecionado no dropdown)
        if ($request->filled('origem')) {
            $query->where('origem', $request->origem);
        }

        // 3. Busca a lista de Origens únicas para o Select do topo
        // Isso resolve o erro "Undefined variable $origens"
        $origens = Cliente::distinct()->pluck('origem')->filter()->values();

        $clientes = $query->select([
            'codEmpresa', 
            'codCliente', 
            'cnpj', 
            'razaoSocial', 
            'cidade', 
            'uf', 
            'origem', 
            'dataAtualizacao'
        ])
        ->orderBy('dataAtualizacao', 'desc')
        ->paginate(15)
        ->withQueryString();

        // Enviamos 'clientes' e 'origens' para a View
        return view('pages.clientes.index', compact('clientes', 'origens'));
    }

    /**
     * Exibe o detalhe do cliente no Popup (Modal)
     * Busca pela CHAVE TRIPLA: codCliente + codEmpresa + origem
     */
    public function show(Request $request, $id) // O $id aqui receberá o codCliente da URL
    {
        // 1. Limpamos os valores para evitar erros de espaços do banco (Char/Varchar)
        $codCliente = trim($id);
        $codEmpresa = trim($request->query('codEmpresa'));
        $origem     = trim($request->query('origem'));

        // 2. Fazemos a busca pela CHAVE COMPOSTA real
        $cliente = Cliente::where('codCliente', $codCliente)
                        ->where('codEmpresa', $codEmpresa)
                        ->whereRaw("TRIM(origem) = ?", [$origem])
                        ->first();

        if (!$cliente) {
            return response("Registro não encontrado para a combinação: Cliente $codCliente, Empresa $codEmpresa e Origem $origem", 404);
        }

        $labels = $this->getTableMetadata('clientes'); 
        return view('pages.clientes.partials.detalhes', compact('labels', 'cliente'));
    }
}