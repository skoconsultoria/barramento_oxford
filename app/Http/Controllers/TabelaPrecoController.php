<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Imports\TabelaProdutoImport;
use Maatwebsite\Excel\Facades\Excel;


class TabelaPrecoController extends Controller
{
    // ==========================================
    // GERENCIAMENTO DA TABELA DE PREÇOS (PAI)
    // ==========================================

    public function index(Request $request)
    {
        $query = DB::table('tabela_preco');

        if ($request->filled('codTabela')) {
            $query->where('codTabela', 'like', '%' . $request->codTabela . '%');
        }

        if ($request->filled('nomeTabela')) {
            $query->where('nomeTabela', 'like', '%' . $request->nomeTabela . '%');
        }

        $tabelas = $query->orderBy('nomeTabela', 'asc')
                         ->paginate(20)
                         ->withQueryString();

        return view('pages.tabela_precos.index', compact('tabelas'));
    }

    /**
     * Cadastra uma nova tabela de preço (Sempre com origem EXTERNO)
     */
    public function store(Request $request)
    {
        $request->validate([
            'codTabela' => 'required|string|max:50',
            'nomeTabela' => 'required|string|max:255',
            'descricao' => 'nullable|string', // Adicionado na validação
            'codTipoPedido' => 'nullable|string|max:50'
        ]);

        try {
            $codEmpresaFixo = '999999';

            $existe = DB::table('tabela_preco')
                ->where('codEmpresa', $codEmpresaFixo)
                ->where('codTabela', $request->codTabela)
                ->exists();

            if ($existe) {
                return redirect()->back()->withInput()->with('error', 'O código de tabela informado já está cadastrado.');
            }

            DB::table('tabela_preco')->insert([
                'codEmpresa' => $codEmpresaFixo,
                'codTabela' => $request->codTabela,
                'nomeTabela' => $request->nomeTabela,
                'descricao' => $request->descricao, // Gravando no banco
                'codTipoPedido' => $request->codTipoPedido,
                'origem' => 'EXTERNO',
            ]);

            return redirect()->route('tabela_precos.index')->with('success', 'Tabela de preços cadastrada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erro ao salvar tabela: ' . $e->getMessage());
        }
}

    /**
     * Atualiza a tabela de preço (Apenas se a origem for EXTERNO)
     */
    public function update(Request $request)
    {
        $request->validate([
            'codTabela' => 'required|string',
            'nomeTabela' => 'required|string|max:255',
            'descricao' => 'nullable|string', // Adicionado na validação
            'codTipoPedido' => 'nullable|string|max:50'
        ]);

        try {
            $tabela = DB::table('tabela_preco')->where('codTabela', $request->codTabela)->first();

            if (!$tabela) {
                return redirect()->back()->with('error', 'Tabela de preços não encontrada.');
            }

            if (trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Ação não permitida! Esta tabela possui origem automática e não pode ser editada.');
            }

            DB::table('tabela_preco')->where('codTabela', $request->codTabela)->update([
                'nomeTabela' => $request->nomeTabela,
                'descricao' => $request->descricao, // Atualizando no banco
                'codTipoPedido' => $request->codTipoPedido,
            ]);

            return redirect()->route('tabela_precos.index')->with('success', 'Tabela de preços atualizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar tabela: ' . $e->getMessage());
        }
    }

    /**
     * Exclui a tabela de preço e seus produtos associados (Apenas se origem for EXTERNO)
     */
    public function destroy($codTabela)
    {
        try {
            $tabela = DB::table('tabela_preco')->where('codTabela', $codTabela)->first();

            if (!$tabela) {
                return redirect()->back()->with('error', 'Tabela de preços não encontrada.');
            }

            // SEGURANÇA: Bloqueia exclusão se não for de origem EXTERNO
            if (trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Ação não permitida! Esta tabela possui origem automática e não pode ser excluída.');
            }

            // Remove primeiro os produtos vinculados para não violar a chave estrangeira
            DB::table('tabela_preco_produto')->where('codTabela', $codTabela)->delete();

            // Exclui a tabela pai
            DB::table('tabela_preco')->where('codTabela', $codTabela)->delete();

            return redirect()->route('tabela_precos.index')->with('success', 'Tabela de preço excluída com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao excluir tabela: ' . $e->getMessage());
        }
    }

    // ==========================================
    // GERENCIAMENTO DOS ITENS DA TABELA (FILHO)
    // ==========================================

    public function itens(Request $request, $codTabela)
    {
        $tabela = DB::table('tabela_preco')->where('codTabela', $codTabela)->first();

        if (!$tabela) {
            return redirect()->route('tabela_precos.index')->with('error', 'Tabela de preço não encontrada.');
        }

        $colunasInfo = DB::select("
            SELECT COLUMN_NAME, COLUMN_COMMENT 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'tabela_preco_produto'
        ");

        $labels = [];
        foreach ($colunasInfo as $coluna) {
            $labels[$coluna->COLUMN_NAME] = !empty($coluna->COLUMN_COMMENT) 
                ? $coluna->COLUMN_COMMENT 
                : ucwords($coluna->COLUMN_NAME);
        }

        $labels['nomeTabela'] = 'Nome da Tabela';

        $query = DB::table('tabela_preco_produto as tpp')
            ->join('tabela_preco as tp', 'tpp.codTabela', '=', 'tp.codTabela')
            ->select(
                'tpp.codEmpresa',
                'tpp.codTabela',
                'tpp.codProduto',
                'tpp.preco',
                'tpp.descricaoProd',
                'tp.nomeTabela'
            )
            ->where('tpp.codTabela', $codTabela);

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function($q) use ($busca) {
                $q->where('tpp.codProduto', 'like', "%{$busca}%")
                  ->orWhere('tpp.descricaoProd', 'like', "%{$busca}%");
            });
        }

        $itens = $query->paginate(25)->withQueryString();

        return view('pages.tabela_precos.itens', compact('tabela', 'itens', 'labels', 'codTabela'));
    }

    /**
     * Insere um novo produto na tabela de preço
     */
    public function storeItem(Request $request)
    {
        $request->validate([
            'codEmpresa'    => 'required|string',
            'codTabela'     => 'required|string',
            'codProduto'    => 'required|string|max:50',
            'preco'         => 'required|numeric|min:0',
            'descricaoProd' => 'nullable|string|max:255'
        ]);

        try {
            // SEGURANÇA ADICIONAL: Verifica se a tabela destino é realmente de origem EXTERNO
            $tabela = DB::table('tabela_preco')->where('codTabela', $request->codTabela)->first();
            if (!$tabela || trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Ação não permitida! Não é possível incluir itens em tabelas automáticas.');
            }

            // Verifica se o produto já existe nessa mesma tabela para evitar duplicidade de chave primária
            $existe = DB::table('tabela_preco_produto')
                ->where('codEmpresa', $request->codEmpresa)
                ->where('codTabela', $request->codTabela)
                ->where('codProduto', $request->codProduto)
                ->exists();

            if ($existe) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "O produto {$request->codProduto} já está cadastrado nesta tabela de preço!");
            }

            // Insere no banco
            DB::table('tabela_preco_produto')->insert([
                'codEmpresa'    => $request->codEmpresa,
                'codTabela'     => $request->codTabela,
                'codProduto'    => $request->codProduto,
                'preco'         => $request->preco,
                'descricaoProd' => $request->descricaoProd,
            ]);

            return redirect()->back()->with('success', 'Produto adicionado com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Falha ao adicionar o produto: ' . $e->getMessage());
        }
    }
    
    /**
     * Atualiza o preço e a descrição de um item da tabela de preço
     */
    public function updateItem(Request $request)
    {
        $request->validate([
            'codEmpresa'    => 'required|string',
            'codTabela'     => 'required|string',
            'codProduto'    => 'required|string',
            'preco'         => 'required|numeric|min:0',
            'descricaoProd' => 'nullable|string|max:255'
        ]);

        try {
            // SEGURANÇA ADICIONAL: Verifica se a tabela destino é de origem EXTERNO
            $tabela = DB::table('tabela_preco')->where('codTabela', $request->codTabela)->first();
            if (!$tabela || trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Ação não permitida! Não é possível atualizar itens de tabelas automáticas.');
            }

            DB::table('tabela_preco_produto')
                ->where('codEmpresa', $request->codEmpresa)
                ->where('codTabela', $request->codTabela)
                ->where('codProduto', $request->codProduto)
                ->update([
                    'preco'         => $request->preco,
                    'descricaoProd' => $request->descricaoProd,
                ]);

            return redirect()->back()->with('success', 'Item atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Falha ao atualizar o item: ' . $e->getMessage());
        }
    }

    /**
     * Remove a associação de um produto da tabela de preço
     */
    public function deleteItem($codEmpresa, $codTabela, $codProduto)
    {
        try {
            // SEGURANÇA ADICIONAL: Verifica se a tabela destino é de origem EXTERNO
            $tabela = DB::table('tabela_preco')->where('codTabela', $codTabela)->first();
            if (!$tabela || trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Ação não permitida! Não é possível remover itens de tabelas automáticas.');
            }

            DB::table('tabela_preco_produto')
                ->where('codEmpresa', $codEmpresa)
                ->where('codTabela', $codTabela)
                ->where('codProduto', $codProduto)
                ->delete();

            return redirect()->back()->with('success', 'Item removido da tabela com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Falha ao remover o item: ' . $e->getMessage());
        }
    }
    public function importarXls(Request $request, $codTabela)
    {
        // Valida se o arquivo foi enviado e se possui formato válido de planilha
        $request->validate([
            'arquivo_xls' => 'required|file|mimes:xls,xlsx|max:10240', // Limite de 10MB
        ]);

        try {
            // Busca a tabela pai para extrair o codEmpresa real e validar a origem
            $tabela = DB::table('tabela_preco')->where('codTabela', $codTabela)->first();

            if (!$tabela) {
                return redirect()->back()->with('error', 'Tabela de preços pai não encontrada.');
            }

            // SEGURANÇA: Permite apenas se a origem for estritamente EXTERNO
            if (trim(strtoupper($tabela->origem ?? '')) !== 'EXTERNO') {
                return redirect()->back()->with('error', 'Operação negada! Esta tabela possui origem automática e não aceita importações.');
            }

            // Executa a importação repassando o codEmpresa e o codTabela do pai
            Excel::import(new TabelaProdutoImport($tabela->codEmpresa, $tabela->codTabela), $request->file('arquivo_xls'));

            return redirect()->back()->with('success', 'Planilha processada e importada com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Falha ao processar planilha: ' . $e->getMessage());
        }
    }
}