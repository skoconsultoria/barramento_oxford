<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RepresentanteController;
use App\Http\Controllers\Api\RepresentanteClienteController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\TabelaPrecoController;
use App\Http\Controllers\Api\TabelaRepresController;
use App\Http\Controllers\Api\TabelaPrecoProdutoController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\LinhaController;
use App\Http\Controllers\Api\DecoracaoController;
use App\Http\Controllers\Api\CondicaoVendaController;
use App\Http\Controllers\Api\EstoqueController;
use App\Http\Controllers\Api\ClasseDescontoController;
use App\Http\Controllers\Api\TituloAbertoController;
use App\Http\Controllers\Api\PedidoLogImportacaoController;

/*
|--------------------------------------------------------------------------
| Rota Pública (Autenticação)
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rotas Protegidas por Bearer Token (Laravel Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Usuário Autenticado & Revogação de Token
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Representantes
    Route::post('/representantes', [RepresentanteController::class, 'store']);
    Route::get('/representantes', [RepresentanteController::class, 'index']);
    Route::get('/representantes/{codRepres}', [RepresentanteController::class, 'show']);

    // Representantes-Clientes (View)
    Route::get('/representantes-clientes', [RepresentanteClienteController::class, 'index']);

    // Clientes
    Route::post('/clientes', [ClienteController::class, 'store']);
    Route::get('/clientes', [ClienteController::class, 'index']);

    // Marcas
    Route::get('/marcas', [MarcaController::class, 'index']);
    Route::post('/marcas', [MarcaController::class, 'store']);

    // Condições de Pagamento / Venda
    Route::get('/condicao-venda', [CondicaoVendaController::class, 'index']);
    Route::post('/condicao-venda', [CondicaoVendaController::class, 'store']);

    // Linhas
    Route::get('/linhas', [LinhaController::class, 'index']);
    Route::post('/linhas', [LinhaController::class, 'store']);

    // Tabela de Preço
    Route::get('/tabela-preco', [TabelaPrecoController::class, 'index']);
    Route::post('/tabela-preco', [TabelaPrecoController::class, 'store']);
    Route::post('/tabelas-cab', [TabelaPrecoController::class, 'store']);

    // Tabela x Representante
    Route::get('/tabela-repres', [TabelaRepresController::class, 'index']);
    Route::post('/tabela-repres', [TabelaRepresController::class, 'store']);
    Route::post('/tabelas-repres', [TabelaRepresController::class, 'store']);

    // Títulos em Aberto
    Route::get('/titulos-aberto', [TituloAbertoController::class, 'index']);
    Route::post('/titulos-aberto', [TituloAbertoController::class, 'store']);

    // Decorações
    Route::get('/decoracoes', [DecoracaoController::class, 'index']);
    Route::post('/decoracoes', [DecoracaoController::class, 'store']);

    // Classes de Desconto
    Route::post('/classes-desconto', [ClasseDescontoController::class, 'store']);
    Route::get('/classes-desconto', [ClasseDescontoController::class, 'index']);

    // Logs de Importação de Pedidos
    Route::post('/pedidos/log-importacao', [PedidoLogImportacaoController::class, 'store']);

    // Tabela Preço x Produto
    Route::post('/tabelas-preco-produtos', [TabelaPrecoProdutoController::class, 'store']);
    Route::get('/tabelas-preco-produtos', [TabelaPrecoProdutoController::class, 'index']);

    // Pedidos
    Route::post('/pedidos', [PedidoController::class, 'store']);
    Route::get('/pedidos', [PedidoController::class, 'index']);

    // Subgrupo com Limitação de Requisições (Throttle + Auth)
    Route::middleware('throttle:1000,1')->group(function () {
        Route::post('/produtos', [ProdutoController::class, 'store']);
        Route::get('/produtos', [ProdutoController::class, 'index']);
        Route::post('/estoque-centralizado', [EstoqueController::class, 'store']);
    });

});