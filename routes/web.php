<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RepresentanteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\TabelaPrecoController;
use App\Http\Controllers\Api\TipoVendaController;
use App\Http\Controllers\Api\PedidoNotaController;
use App\Http\Controllers\PedidoCapaController;

// 1. Rota Raiz (Redireciona para login se não estiver logado)
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// 2. Dashboard e Home (Unificados)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/home', function () {
        return view('dashboard');
    })->name('home');
});

// 3. Grupo Protegido Web
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Clientes - Crud completo (Removemos a rota duplicada .show implícita usando 'except')
    Route::resource('clientes', ClienteController::class)->except(['show']);

    // Rota customizada para buscar os detalhes que vão dentro do Popup (Substitui o show do resource)
    Route::get('/clientes/{id}', [ClienteController::class, 'show'])
         ->where('id', '.*')
         ->name('clientes.show');

    // NOVA ROTA: Representantes
    Route::get('/representantes', [RepresentanteController::class, 'index'])->name('representantes.index');
    Route::get('/representantes/{codRepres}/tabelas', [RepresentanteController::class, 'listarTabelas'])->name('representantes.tabelas');

    // NOVA ROTA: Produtos
    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

    // NOVA ROTA: Tabela de Preços
    Route::get('/tabela-precos', [TabelaPrecoController::class, 'index'])->name('tabela_precos.index');
    Route::post('/tabela-precos', [TabelaPrecoController::class, 'store'])->name('tabela_precos.store');
    Route::put('/tabela-precos/update', [TabelaPrecoController::class, 'update'])->name('tabela_precos.update');
    Route::delete('/tabela-precos/delete/{codTabela}', [TabelaPrecoController::class, 'destroy'])->name('tabela_precos.delete');
    Route::post('/tabela-precos/{codTabela}/importar-xls', [TabelaPrecoController::class, 'importarXls'])->name('tabela_precos.importar_xls');

    // NOVA ROTA: Itens da Tabela de Preços Produtos
    Route::get('/tabela-precos/{codTabela}/itens', [TabelaPrecoController::class, 'itens'])
    ->name('tabela_precos.itens');

    // NOVA ROTA: Atualizar Itens da Tabela de Preços Produtos
    Route::put('/tabela-precos/itens/update', [TabelaPrecoController::class, 'updateItem'])
    ->name('tabela_precos.itens.update');

    // NOVA ROTA: Deletar Itens da Tabela de Preços Produtos
    Route::delete('/tabela-precos/itens/delete/{codEmpresa}/{codTabela}/{codProduto}', [TabelaPrecoController::class, 'deleteItem'])
    ->name('tabela_precos.itens.delete');

    // NOVA ROTA: Adicionar Itens da Tabela de Preços Produtos
    Route::post('/tabela-precos/itens/store', [TabelaPrecoController::class, 'storeItem'])
    ->name('tabela_precos.itens.store');

    // NOVA ROTA: Pedidos
    Route::get('/pedidos', [\App\Http\Controllers\PedidoCapaController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{origem}/{codPedido}/logs', [PedidoCapaController::class, 'logs'])->name('pedidos.logs');
    Route::post('/pedidos/reprocessar', [PedidoCapaController::class, 'reprocessar'])->name('pedidos.reprocessar');
});

// 4. Grupo de APIs do Barramento (Com prefixo 'api/')
// Trocado 'auth' por 'api' para aceitar requisições externas sem carregar sessão web
Route::prefix('api')->middleware('api')->group(function () {
    // Rotas para a sincronização dinâmica de tipos de venda
    Route::post('/tipos-venda', [TipoVendaController::class, 'store']);
    Route::get('/tipos-venda', [TipoVendaController::class, 'index']);

    // Rotas para a sincronização dinâmica de notas de pedidos
    Route::post('/pedido-notas', [PedidoNotaController::class, 'store']);
    Route::get('/pedido-notas', [PedidoNotaController::class, 'index']);

});

require __DIR__.'/auth.php';