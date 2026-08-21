<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Tabela de Preços x Representantes", description: "Vínculo entre representantes e as tabelas de preços permitidas")]
class TabelaRepresController extends Controller
{
    #[OA\Get(
        path: "/api/tabela-repres",
        summary: "Lista vínculos de tabelas por representante",
        tags: ["Tabela de Preços x Representantes"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "codRepres", in: "query", description: "Código do Representante", required: false, schema: new OA\Schema(type: "string"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    public function index(Request $request)
    {
        $query = DB::table('tabela_preco_representante');

        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        if ($request->filled('codRepres')) {
            $query->where('codRepres', $request->codRepres);
        }

        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/tabela-repres",
        summary: "Vincula ou atualiza tabela de preço para representante (Upsert)",
        tags: ["Tabela de Preços x Representantes"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codRepres", "codTabela"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "integer", example: 1),
                    new OA\Property(property: "codRepres", type: "string", example: "R001"),
                    new OA\Property(property: "codTabela", type: "string", example: "001")
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso no processamento")]
    #[OA\Response(response: 400, description: "Dados obrigatórios ausentes")]
    public function store(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $tabela = 'tabela_preco_representante'; 
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // Ajustado para usar exatamente os nomes das colunas da tabela
        $filtrosChave = [
            'codEmpresa' => $request->codEmpresa,
            'codRepres'  => $request->codRepres, // Antes estava codRepresentante
            'codTabela'  => $request->codTabela
        ];

        // Validação usando os campos corretos
        if (!$request->codEmpresa || !$request->codRepres || !$request->codTabela) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'Os campos codEmpresa, codRepres e codTabela são obrigatórios.'
            ], 400);
        }

        try {
            // O updateOrInsert agora encontrará o registro corretamente
            DB::table($tabela)->updateOrInsert($filtrosChave, $dadosParaSalvar);

            return response()->json([
                'status'  => 'sucesso', 
                'message' => "Vínculo do representante {$request->codRepres} processado com sucesso."
            ], 200);

        } catch (\Exception $e) {
            \Log::error("Erro Integração {$tabela}: " . $e->getMessage());
            return response()->json([
                'status'  => 'erro', 
                'message' => 'Erro ao processar vínculo',
                'debug'   => $e->getMessage()
            ], 500);
        }
    }
}