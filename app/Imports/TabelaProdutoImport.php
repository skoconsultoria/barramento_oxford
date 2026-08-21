<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class TabelaProdutoImport implements ToCollection, WithHeadingRow
{
    protected $codTabela;
    protected $codEmpresa;

    // Recebemos os dados da tabela pai vindos do Controller
    public function __construct($codEmpresa, $codTabela)
    {
        $this->codEmpresa = $codEmpresa;
        $this->codTabela = $codTabela;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Ignora linhas que não possuem o código do produto preenchido
            if (empty($row['codproduto'])) {
                continue;
            }

            // Tratamento do preço (converte "1.500,50" ou "1500.50" para o padrão float do MySQL)
            $preco = $row['preco'];

            // Se for um número vindo do Excel (float ou int), não removemos nada!
            if (is_numeric($preco)) {
                $preco = (float) $preco;
            } elseif (is_string($preco)) {
                // Se vier como texto (ex: "10,50" ou "1.500,50"), tratamos o padrão brasileiro
                $preco = str_replace(['.', ','], ['', '.'], $preco);
                $preco = (float) $preco;
            } else {
                $preco = 0.00;
            }

            // REGRAS DE UPINSERT: Atualiza se existir as 3 chaves, senão insere.
            DB::table('tabela_preco_produto')->updateOrInsert(
                [
                    'codEmpresa' => $this->codEmpresa,
                    'codTabela'  => $this->codTabela,
                    'codProduto' => trim($row['codproduto']),
                ],
                [
                    'preco'         => $preco,
                    'descricaoProd' => $row['descricaoprod'] ?? null,
                ]
            );
        }
    }
}