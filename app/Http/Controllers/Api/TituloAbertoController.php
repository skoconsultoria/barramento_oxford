<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Titulos em Aberto", description: "Gerenciamento dinâmico e Upsert de títulos em aberto")]
class TituloAbertoController extends Controller
{
    #[OA\Get(
        path: "/api/titulos-aberto",
        summary: "Lista títulos em aberto com filtros",
        tags: ["Titulos em Aberto"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "codEmpresa",
                in: "query",
                description: "Filtrar por Código da Empresa (Obrigatório)",
                required: true, // Somente este campo é obrigatório no GET
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "codCliente",
                in: "query",
                description: "Filtrar por Código do Cliente",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "titulo",
                in: "query",
                description: "Filtrar por Número/Código do Título",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "notaFiscal",
                in: "query",
                description: "Filtrar por Nota Fiscal",
                required: false,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Sucesso")
        ]
    )]
    public function index(Request $request)
    {
        // Validação rápida caso tentem burlar o Swagger no GET
        if (!$request->filled('codEmpresa')) {
            return response()->json([
                'status' => 'erro',
                'message' => 'O parâmetro codEmpresa é obrigatório na consulta.'
            ], 400);
        }

        $query = DB::table('titulos_Aberto')->where('codEmpresa', $request->codEmpresa);

        if ($request->filled('codCliente')) {
            $query->where('codCliente', $request->codCliente);
        }
        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }
        if ($request->filled('notaFiscal')) {
            $query->where('notaFiscal', 'like', '%' . $request->notaFiscal . '%');
        }

        return response()->json($query->limit(50)->get());
    }

    #[OA\Post(
        path: "/api/titulos-aberto",
        summary: "Upsert dinâmico de Títulos em Aberto",
        tags: ["Titulos em Aberto"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["codEmpresa", "codCliente", "titulo", "notaFiscal"],
                example: [
                    "codEmpresa" => "01",
                    "codCliente" => "CLI-010",
                    "titulo" => "FAT-12345",
                    "notaFiscal" => "NF-8852"
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Processado com sucesso"),
            new OA\Response(response: 400, description: "Erro nos dados obrigatórios")
        ]
    )]
    public function store(Request $request)
    {
        $tabela = 'titulos_Aberto';
        
        $colunasNoBanco = Schema::getColumnListing($tabela);
        $dadosParaSalvar = $request->only($colunasNoBanco);

        // Validação das chaves do POST
        if (!$request->codEmpresa || !$request->codCliente || !$request->titulo || !$request->notaFiscal) {
            return response()->json([
                'status' => 'erro', 
                'message' => 'Os campos codEmpresa, codCliente, titulo e notaFiscal são obrigatórios para realizar o Upsert.'
            ], 400);
        }

        $filtrosChave = [
            'codEmpresa' => $request->codEmpresa,
            'codCliente' => $request->codCliente,
            'titulo'     => $request->titulo,
            'notaFiscal' => $request->notaFiscal
        ];

        try {
            DB::table($tabela)->updateOrInsert($filtrosChave, $dadosParaSalvar);
            
            return response()->json([
                'status' => 'sucesso', 
                'message' => "Título {$request->titulo} processado com sucesso para a chave informada."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro', 
                'message' => $e->getMessage()
            ], 500);
        }
    }
}