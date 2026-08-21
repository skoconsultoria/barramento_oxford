<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

#[OA\Info(title: "API Barramento", version: "1.0.0")]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Server(url: "http://187.77.249.155:8080", description: "Servidor Homologação")]

// A ORDEM COMEÇA AQUI:
#[OA\Tag(name: "Representantes", description: "Gerenciamento de Representantes do Barramento")]
#[OA\Tag(name: "Representantes x Clientes", description: "Consulta da carteira de clientes (View)")]
#[OA\Tag(name: "Tabela de Preços", description: "Gerenciamento das configurações de tabelas de preços")]
#[OA\Tag(name: "Tabela de Preços x Produtos", description: "Vínculo de preços específicos de produtos")]
#[OA\Tag(name: "Tabela de Preços x Representantes", description: "Vínculo entre representantes e tabelas permitidas")]
#[OA\Tag(name: "Clientes", description: "Gerenciamento de Clientes")]

#[OA\Tag(name: "Autenticação", description: "Endpoints para login e encerramento de sessão")]

// Adicione as novas conforme criar (Marcas, Linhas, etc.)
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}