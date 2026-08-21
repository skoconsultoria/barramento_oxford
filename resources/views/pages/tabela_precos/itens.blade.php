<x-app-layout>
    @php
        // Define se o usuário tem permissão para alterar dados baseado na origem da tabela
        $podeEditar = trim(strtoupper($tabela->origem ?? '')) === 'EXTERNO';
    @endphp

    {{-- Container Principal: Trava a altura na tela --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Cabeçalho e Filtro local --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -35px;">
            <div class="container-fluid px-4 pt-3 pb-2">
                
                {{-- Alertas do Sistema --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show p-2 mb-2 small rounded-3" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show p-2 mb-2 small rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Cabeçalho Ajustado com os Botões de Ação --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('tabela_precos.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
                            <i class="bi bi-arrow-left-short fs-5"></i>
                        </a>
                        <div>
                            <h2 class="fw-bold mb-0 text-dark">Itens da Tabela: {{ $tabela->nomeTabela }}</h2>
                            <p class="text-muted small mb-0 ms-1">
                                Código: <span class="fw-bold text-primary">{{ $tabela->codTabela }}</span> 
                                | Código Tipo de Pedido: {{ $tabela->codTipoPedido }} 
                                | Origem: <span class="badge {{ $podeEditar ? 'bg-success' : 'bg-secondary' }} text-white font-monospace">{{ $tabela->origem ?? 'Não informada' }}</span>
                                @if(!$podeEditar)
                                    <span class="text-danger fw-semibold ms-2"><i class="bi bi-lock-fill"></i> (Apenas Leitura)</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    {{-- Botões de Ação (Condicionais baseados na permissão) --}}
                    <div class="d-flex gap-2">
                        @if($podeEditar)
                            {{-- Botão Importar .xls --}}
                            <button type="button" class="btn btn-outline-primary rounded-pill px-4 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalImportarXls">
                                <i class="bi bi-file-earmark-excel"></i>
                                <span>Importar .xls</span>
                            </button>

                            {{-- Botão Novo Produto --}}
                            <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNovoItem">
                                <i class="bi bi-plus-lg"></i>
                                <span>Novo Produto</span>
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary rounded-pill px-4 shadow-sm d-flex align-items-center gap-2" disabled title="Edição permitida apenas para tabelas de origem EXTERNO">
                                <i class="bi bi-lock-fill"></i>
                                <span>Apenas Leitura</span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2">
                        <form action="{{ route('tabela_precos.itens', $codTabela) }}" method="GET" class="d-flex align-items-end gap-2 flex-nowrap">
                            
                            {{-- BUSCA POR PRODUTO/DESCRIÇÃO --}}
                            <div class="flex-grow-1">
                                <label class="mini-label">Buscar Produto</label>
                                <input type="text" name="busca" class="form-control border-0 shadow-sm" placeholder="Digite o código ou descrição do produto..." value="{{ request('busca') }}">
                            </div>

                            {{-- BOTÕES --}}
                            <div class="d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                                    <i class="bi bi-search"></i> Filtrar
                                </button>
                                <a href="{{ route('tabela_precos.itens', $codTabela) }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
                                    <i class="bi bi-x-circle me-1"></i> Limpar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ÁREA DE SCROLL: Grid de Itens --}}
        <div class="flex-grow-1 overflow-auto bg-gray-50">
            <div class="container-fluid px-4 py-4">
                <div class="card border-0 shadow-sm rounded-4 d-flex flex-column">
                    <div class="card-body p-0 flex-grow-1">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold sticky-top" style="top: 0; z-index: 10;">
                                    <tr>
                                        <th class="px-4 py-3" style="width: 150px;">{{ $labels['codProduto'] ?? 'CÓD. PRODUTO' }}</th>
                                        <th class="py-3">{{ $labels['descricaoProd'] ?? 'DESCRIÇÃO' }}</th>
                                        <th class="py-3 text-end" style="width: 150px;">{{ $labels['preco'] ?? 'PREÇO' }}</th>
                                        <th class="py-3 px-4" style="width: 200px;">{{ $labels['nomeTabela'] ?? 'TABELA' }}</th>
                                        <th class="py-3 text-center" style="width: 120px;">AÇÕES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($itens as $item)
                                        <tr>
                                            <td class="px-4 fw-bold text-dark">
                                                {{ $item->codProduto }}
                                            </td>
                                            <td class="fw-semibold text-secondary">
                                                {{ $item->descricaoProd ?? 'Sem descrição cadastrada' }}
                                            </td>
                                            <td class="fw-bold text-success text-end">
                                                R$ {{ number_format($item->preco, 2, ',', '.') }}
                                            </td>
                                            <td class="px-4 text-muted small">
                                                {{ $item->nomeTabela }}
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    {{-- Botão Editar (Apenas se for EXTERNO) --}}
                                                    <button type="button" 
                                                            class="btn btn-sm {{ $podeEditar ? 'btn-outline-primary' : 'btn-outline-secondary opacity-50' }} rounded-circle edit-item-btn"
                                                            {{ $podeEditar ? '' : 'disabled' }}
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditarItem"
                                                            data-empresa="{{ $item->codEmpresa }}"
                                                            data-tabela="{{ $item->codTabela }}"
                                                            data-produto="{{ $item->codProduto }}"
                                                            data-descricao="{{ $item->descricaoProd }}"
                                                            data-preco="{{ $item->preco }}"
                                                            title="{{ $podeEditar ? 'Editar Item' : 'Edição bloqueada (Origem não é EXTERNO)' }}">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                    
                                                    {{-- Botão Excluir (Apenas se for EXTERNO) --}}
                                                    <button type="button" 
                                                            class="btn btn-sm {{ $podeEditar ? 'btn-outline-danger' : 'btn-outline-secondary opacity-50' }} rounded-circle delete-item-btn"
                                                            {{ $podeEditar ? '' : 'disabled' }}
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalExcluirItem"
                                                            data-empresa="{{ $item->codEmpresa }}"
                                                            data-tabela="{{ $item->codTabela }}"
                                                            data-produto="{{ $item->codProduto }}"
                                                            data-descricao="{{ $item->descricaoProd }}"
                                                            title="{{ $podeEditar ? 'Excluir Item' : 'Exclusão bloqueada (Origem não é EXTERNO)' }}">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhum produto vinculado a esta tabela de preço.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    @if($itens->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $itens->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODALS - SÓ RENDERIZA SE TIVER PERMISSÃO DE EDIÇÃO --}}
    @if($podeEditar)
        {{-- MODAL IMPORTAR .XLS --}}
        <div class="modal fade" id="modalImportarXls" tabindex="-1" aria-labelledby="modalImportarXlsLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-dark" id="modalImportarXlsLabel">Importar Itens da Planilha</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tabela_precos.importar_xls', $codTabela) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body py-3">
                            <p class="text-muted small mb-3">
                                Selecione um arquivo excel contendo as seguintes colunas obrigatórias na primeira linha (cabeçalho):
                                <br><code class="bg-light p-1 d-block mt-2 rounded fw-bold text-danger text-center">[codProduto, preco, descricaoProd]</code>
                            </p>
                            
                            <div class="mb-3">
                                <label class="mini-label">Arquivo de Planilha (.xls)</label>
                                <input type="file" name="arquivo_xls" class="form-control border shadow-sm" accept=".xls" required>
                                <div class="form-text text-muted x-small">Apenas arquivos puramente estruturados em formato antigo do Excel (.xls) são aceitos.</div>
                            </div>
                            
                            <div class="alert alert-warning small rounded-3 p-2 mb-0" role="alert">
                                <i class="bi bi-info-circle-fill me-1"></i>
                                <strong>Regra de UpInsert:</strong> Produtos com a mesma combinação de chaves já existentes na base serão atualizados; os novos serão criados.
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Iniciar Importação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL NOVO ITEM (CADASTRAR) --}}
        <div class="modal fade" id="modalNovoItem" tabindex="-1" aria-labelledby="modalNovoItemLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-dark" id="modalNovoItemLabel">Vincular Novo Produto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tabela_precos.itens.store') }}" method="POST">
                        @csrf
                        
                        @php
                            $empresaRaw = $tabela->codEmpresa ?? $tabela->cod_empresa ?? $tabela->idEmpresa ?? 1;
                            $codigoEmpresaFinal = str_pad((string)$empresaRaw, 3, '0', STR_PAD_LEFT);
                            $codigoTabelaFinal = str_pad((string)$codTabela, 3, '0', STR_PAD_LEFT);
                        @endphp

                        <div class="modal-body py-3">
                            <div class="row g-3">
                                {{-- Empresa --}}
                                <div class="col-md-6">
                                    <label class="mini-label">Código da Empresa</label>
                                    <input type="text" class="form-control bg-light border-0 text-muted" value="{{ $codigoEmpresaFinal }}" readonly>
                                    <input type="hidden" name="codEmpresa" value="{{ $codigoEmpresaFinal }}">
                                </div>

                                {{-- Tabela --}}
                                <div class="col-md-6">
                                    <label class="mini-label">Código da Tabela</label>
                                    <input type="text" class="form-control bg-light border-0 text-muted" value="{{ $codigoTabelaFinal }}" readonly>
                                    <input type="hidden" name="codTabela" value="{{ $codigoTabelaFinal }}">
                                </div>

                                {{-- Código do Produto --}}
                                <div class="col-12">
                                    <label class="mini-label">Código do Produto</label>
                                    <input type="text" name="codProduto" class="form-control border shadow-sm" placeholder="Ex: PROD001" value="{{ old('codProduto') }}" required>
                                </div>

                                {{-- Descrição do Produto --}}
                                <div class="col-12">
                                    <label class="mini-label">Descrição do Produto (Opcional)</label>
                                    <input type="text" name="descricaoProd" class="form-control border shadow-sm" placeholder="Ex: Parafuso Sextavado" value="{{ old('descricaoProd') }}">
                                </div>

                                {{-- Preço --}}
                                <div class="col-12">
                                    <label class="mini-label">Preço de Venda (R$)</label>
                                    <input type="number" name="preco" step="0.01" min="0" class="form-control border shadow-sm" placeholder="0,00" value="{{ old('preco') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">Cadastrar Produto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDITAR ITEM --}}
        <div class="modal fade" id="modalEditarItem" tabindex="-1" aria-labelledby="modalEditarItemLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-dark" id="modalEditarItemLabel">Editar Preço do Produto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tabela_precos.itens.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="codEmpresa" id="edit_codEmpresa">
                        <input type="hidden" name="codTabela" id="edit_codTabela">
                        <input type="hidden" name="codProduto" id="edit_codProduto">

                        <div class="modal-body py-3">
                            <div class="mb-3">
                                <label class="mini-label">Código do Produto</label>
                                <input type="text" id="display_codProduto" class="form-control bg-light border-0" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="mini-label">Descrição do Produto</label>
                                <input type="text" name="descricaoProd" id="edit_descricaoProd" class="form-control border shadow-sm">
                            </div>
                            <div class="mb-3">
                                <label class="mini-label">Preço de Venda (R$)</label>
                                <input type="number" name="preco" id="edit_preco" step="0.01" min="0" class="form-control border shadow-sm" required>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EXCLUIR ITEM --}}
        <div class="modal fade" id="modalExcluirItem" tabindex="-1" aria-labelledby="modalExcluirItemLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger" id="modalExcluirItemLabel">Confirmar Exclusão</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="mb-0">Tem certeza de que deseja remover o produto <strong id="delete_nome_produto" class="text-dark"></strong> desta tabela de preço?</p>
                        <p class="text-muted small mt-2">Esta ação removerá permanentemente o vínculo do preço deste item nesta tabela de preços do barramento.</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <form id="formExcluirItem" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">Remover Vínculo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- SCRIPTS JS PARA ALIMENTAR AS MODAIS (Apenas se puder editar) --}}
    @if($podeEditar)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // 1. Lógica da Modal de Edição
            const editButtons = document.querySelectorAll('.edit-item-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('edit_codEmpresa').value = this.getAttribute('data-empresa');
                    document.getElementById('edit_codTabela').value = this.getAttribute('data-tabela');
                    document.getElementById('edit_codProduto').value = this.getAttribute('data-produto');
                    document.getElementById('display_codProduto').value = this.getAttribute('data-produto');
                    document.getElementById('edit_descricaoProd').value = this.getAttribute('data-descricao');
                    document.getElementById('edit_preco').value = this.getAttribute('data-preco');
                });
            });

            // 2. Lógica da Modal de Exclusão
            const deleteButtons = document.querySelectorAll('.delete-item-btn');
            const formExcluir = document.getElementById('formExcluirItem');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const empresa = this.getAttribute('data-empresa');
                    const tabela = this.getAttribute('data-tabela');
                    const produto = this.getAttribute('data-produto');
                    const descricao = this.getAttribute('data-descricao') || produto;

                    document.getElementById('delete_nome_produto').innerText = `${produto} - ${descricao}`;
                    
                    // Monta a rota de forma dinâmica no Form da Modal
                    formExcluir.action = `/tabela-precos/itens/delete/${empresa}/${tabela}/${produto}`;
                });
            });
        });
    </script>
    @endif

    <style>
        body { overflow: hidden; }
        .mini-label { 
            font-size: 0.75rem; 
            font-weight: 700; 
            color: #6c757d; 
            text-transform: uppercase; 
            margin-bottom: 3px; 
            display: block; 
        }
        .table thead th { 
            background-color: #f8f9fa !important; 
            border-bottom: 1px solid #dee2e6 !important; 
            white-space: nowrap;
        }
    </style>
</x-app-layout>