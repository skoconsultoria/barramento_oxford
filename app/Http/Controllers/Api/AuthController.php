<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Autenticação", description: "Endpoints para obtenção do token fixo da API")]
class AuthController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Obter token de acesso estático",
        tags: ["Autenticação"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "usuario@empresa.com"),
                    new OA\Property(property: "password", type: "string", format: "password", example: "123456")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Login efetuado com sucesso (retorna o token fixo)",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "token", type: "string", example: "1|aBcDeFg..."),
                        new OA\Property(property: "user", type: "object")
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Credenciais inválidas"
            )
        ]
    )]
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciais inválidas.'
            ], 401);
        }

        // Retorna o mesmo token permanente configurado no .env ou definido estaticamente
        $fixedToken = env('API_FIXED_TOKEN', 'COLE_AQUI_O_TOKEN_GERADO');

        return response()->json([
            'token' => $fixedToken,
            'user'  => $user
        ]);
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "Informa o encerramento da sessão do cliente",
        tags: ["Autenticação"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Sessão encerrada no cliente"
            )
        ]
    )]
    public function logout(Request $request)
    {
        // Não apagamos o token do banco ($user->currentAccessToken()->delete()) 
        // para garantir que ele permaneça ativo e fixo.
        return response()->json([
            'message' => 'Sessão encerrada com sucesso (token permanente mantido).'
        ]);
    }
}