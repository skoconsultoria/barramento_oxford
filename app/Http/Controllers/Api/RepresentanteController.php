<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Representante; 
use OpenApi\Attributes as OA;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[OA\Tag(name: "Representantes", description: "Gerenciamento de Representantes do Barramento")]
class RepresentanteController extends Controller
{
    #[OA\Get(
        path: "/api/representantes",
        summary: "Lista representantes com filtros dinâmicos",
        description: "Se nenhum filtro for passado, retorna os primeiros 100 registros. Se codRepres e codEmpresa forem passados, funciona como um 'show'.",
        tags: ["Representantes"], 
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "codRepres", in: "query", description: "Código do Representante (Exato)", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "nome", in: "query", description: "Parte do nome (Busca parcial)", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "codEmpresa", in: "query", description: "Código da Empresa (Filtro obrigatório para precisão)", required: false, schema: new OA\Schema(type: "integer"))
        ]
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    #[OA\Response(response: 401, description: "Não autorizado")]
    public function index(Request $request)
    {
        $query = Representante::query();

        // Filtro por Empresa
        if ($request->filled('codEmpresa')) {
            $query->where('codEmpresa', $request->codEmpresa);
        }

        // Filtro por Código Exato
        if ($request->filled('codRepres')) {
            $query->where('codRepres', $request->codRepres);
        }

        // Filtro por Nome (Busca parcial)
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        // Caso venha empresa e representante na query string, retorna objeto único
        if ($request->filled(['codEmpresa', 'codRepres'])) {
            $resultado = $query->first();
            if (!$resultado) {
                return response()->json(['message' => 'Representante não encontrado'], 404);
            }
            return response()->json($resultado);
        }

        return response()->json($query->limit(100)->get());
    }

    #[OA\Post(
        path: "/api/representantes",
        summary: "Insere ou atualiza dados de representantes",
        description: "Aceita um único objeto JSON ou uma lista (array) de objetos para gravação via upsert.",
        tags: ["Representantes"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: "Payload contendo os dados do representante ou lote de representantes",
            content: new OA\JsonContent(
                type: "object",
                required: ["codEmpresa", "codRepres", "nome"],
                properties: [
                    new OA\Property(property: "codEmpresa", type: "string", example: "01", description: "Código da empresa"),
                    new OA\Property(property: "codRepres", type: "string", example: "REP001", description: "Código do representante"),
                    new OA\Property(property: "nome", type: "string", example: "REPRESENTANTE EXEMPLO LTDA", description: "Nome do representante"),
                    new OA\Property(property: "email", type: "string", example: "contato@exemplo.com.br", description: "E-mail de contato")
                ],
                example: [
                    "codEmpresa" => "01",
                    "codRepres" => "REP001",
                    "nome" => "REPRESENTANTE EXEMPLO LTDA",
                    "email" => "contato@exemplo.com.br"
                ]
            )
        )
    )]
    #[OA\Response(response: 200, description: "Sucesso")]
    #[OA\Response(response: 400, description: "Dados inválidos")]
    public function store(Request $request)
    {
        $payload = $request->json()->all();

        // Se for envio em Lote (Array de objetos)
        if (is_array($payload) && array_is_list($payload)) {
            DB::beginTransaction();
            try {
                $processados = 0;
                foreach ($payload as $item) {
                    if (empty($item['codEmpresa']) || empty($item['codRepres'])) {
                        continue;
                    }

                    DB::table('representantes')->updateOrInsert(
                        [
                            'codEmpresa' => $item['codEmpresa'],
                            'codRepres'  => $item['codRepres']
                        ],
                        $item
                    );
                    $processados++;
                }
                DB::commit();

                return response()->json([
                    'status'      => 'sucesso',
                    'message'     => 'Lote de representantes processado com sucesso!',
                    'processados' => $processados
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Erro no processamento em lote do POST /api/representantes: " . $e->getMessage());

                return response()->json([
                    'status'  => 'erro',
                    'message' => 'Falha ao processar o lote de representantes',
                    'error'   => $e->getMessage()
                ], 500);
            }
        }

        // Se for envio de um Único Objeto
        $request->validate([
            'codEmpresa' => 'required',
            'codRepres'  => 'required',
            'nome'       => 'required',
        ]);

        $dados = $request->all();

        $query = DB::table('representantes')
                    ->where('codEmpresa', $request->codEmpresa)
                    ->where('codRepres', $request->codRepres);

        if ($query->exists()) {
            $query->update($dados);
            $mensagem = "Representante atualizado com sucesso!";
        } else {
            DB::table('representantes')->insert($dados);
            $mensagem = "Representante criado com sucesso!";
        }

        return response()->json([
            'status'     => 'sucesso',
            'message'    => $mensagem,
            'codEmpresa' => $request->codEmpresa,
            'codRepres'  => $request->codRepres
        ], 200);
    }
}