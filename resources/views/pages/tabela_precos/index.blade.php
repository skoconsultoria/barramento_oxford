<x-app-layout>
    {{-- Container Principal --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Cabeçalho e Filtros --}}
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

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="fw-bold mb-0 text-dark">Tabelas de Preços</h2>
                        <p class="text-muted small mb-0">Gerencie as tabelas de preços cadastradas no sistema</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNovaTabela">
                            <i class="bi bi-plus-lg"></i>
                            <span>Nova Tabela</span>
                        </button>
                    </div>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2">
                        <form action="{{ route('tabela_precos.index') }}" method="GET" class="d-flex align-items-end gap-2 flex-wrap flex-md-nowrap">
                            
                            <div class="flex-grow-1">
                                <label class="mini-label">Código</label>
                                <input type="text" name="codTabela" class="form-control border-0 shadow-sm" placeholder="Ex: 001" value="{{ request('codTabela') }}">
                            </div>

                            <div class="flex-grow-1">
                                <label class="mini-label">Nome da Tabela</label>
                                <input type="text" name="nomeTabela" class="form-control border-0 shadow-sm" placeholder="Digite o nome..." value="{{ request('nomeTabela') }}">
                            </div>

                            <div class="d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                                    <i class="bi bi-search"></i> Filtrar
                                </button>
                                <a href="{{ route('tabela_precos.index') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
                                    <i class="bi bi-x-circle me-1"></i> Limpar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ÁREA DE SCROLL: Tabela de dados --}}
        <div class="flex-grow-1 overflow-auto bg-gray-50">
            <div class="container-fluid px-4 py-4">
                <div class="card border-0 shadow-sm rounded-4 d-flex flex-column">
                    <div class="card-body p-0 flex-grow-1">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold sticky-top" style="top: 0; z-index: 10;">
                                    <tr>
                                        <th class="px-4 py-3" style="width: 120px;">CÓDIGO</th>
                                        <th class="py-3">NOME DA TABELA</th>
                                        <th class="py-3">DESCRIÇÃO</th> {{-- NOVA COLUNA COLOCADA AQUI --}}
                                        <th class="py-3" style="width: 160px;">CÓD. TIPO PEDIDO</th>
                                        <th class="py-3" style="width: 140px;">ORIGEM</th>
                                        <th class="py-3 text-center" style="width: 200px;">AÇÕES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tabelas as $tab)
                                        @php
                                            $podeEditar = trim(strtoupper($tab->origem ?? '')) === 'EXTERNO';
                                        @endphp
                                        <tr>
                                            <td class="px-4 fw-bold text-primary">
                                                {{ $tab->codTabela }}
                                            </td>
                                            <td class="fw-semibold text-secondary">
                                                {{ $tab->nomeTabela }}
                                            </td>
                                            <td class="text-muted small">
                                                {{ $tab->descricao ?? 'Sem descrição' }} {{-- VALOR DA NOVA COLUNA --}}
                                            </td>
                                            <td class="text-muted">
                                                {{ $tab->codTipoPedido ?? 'Não informado' }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $podeEditar ? 'bg-success' : 'bg-light text-dark border' }} px-2 py-1.5 rounded-pill fw-semibold small">
                                                    {{ $tab->origem ?? 'Não informada' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('tabela_precos.itens', $tab->codTabela) }}" 
                                                       class="btn btn-sm btn-outline-primary rounded-pill px-2" 
                                                       title="Ver Itens">
                                                        <i class="bi bi-eye-fill"></i> Itens
                                                    </a>

                                                    <button type="button" 
                                                            class="btn btn-sm {{ $podeEditar ? 'btn-outline-warning' : 'btn-outline-secondary opacity-50' }} rounded-circle edit-tabela-btn"
                                                            {{ $podeEditar ? '' : 'disabled' }}
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditarTabela"
                                                            data-codigo="{{ $tab->codTabela }}"
                                                            data-nome="{{ $tab->nomeTabela }}"
                                                            data-descricao="{{ $tab->descricao }}"
                                                            data-tipopedido="{{ $tab->codTipoPedido }}"
                                                            title="{{ $podeEditar ? 'Editar Tabela' : 'Edição desativada' }}">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>

                                                    <button type="button" 
                                                            class="btn btn-sm {{ $podeEditar ? 'btn-outline-danger' : 'btn-outline-secondary opacity-50' }} rounded-circle delete-tabela-btn"
                                                            {{ $podeEditar ? '' : 'disabled' }}
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalExcluirTabela"
                                                            data-codigo="{{ $tab->codTabela }}"
                                                            data-nome="{{ $tab->nomeTabela }}"
                                                            title="{{ $podeEditar ? 'Excluir Tabela' : 'Exclusão desativada' }}">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-folder-x fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhuma tabela de preço encontrada.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    @if($tabelas->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $tabelas->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 1. MODAL NOVA TABELA (INCLUSÃO) --}}
    <div class="modal fade" id="modalNovaTabela" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Nova Tabela de Preços</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('tabela_precos.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="origem" value="EXTERNO">

                    <div class="modal-body py-3">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="mini-label">Código da Tabela</label>
                                <input type="text" name="codTabela" class="form-control border shadow-sm" placeholder="Ex: 005" required>
                            </div>
                            <div class="col-12">
                                <label class="mini-label">Nome da Tabela</label>
                                <input type="text" name="nomeTabela" class="form-control border shadow-sm" placeholder="Ex: Tabela Varejo Sul" required>
                            </div>
                            {{-- NOVO CAMPO NO CADASTRO --}}
                            <div class="col-12">
                                <label class="mini-label">Descrição</label>
                                <textarea name="descricao" class="form-control border shadow-sm" rows="2" placeholder="Breve descrição dos critérios da tabela..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="mini-label">Cód. Tipo Pedido (Opcional)</label>
                                <input type="text" name="codTipoPedido" class="form-control border shadow-sm" placeholder="Ex: 10">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">Cadastrar Tabela</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 2. MODAL EDITAR TABELA --}}
    <div class="modal fade" id="modalEditarTabela" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Editar Tabela</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('tabela_precos.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="codTabela" id="edit_codTabela">

                    <div class="modal-body py-3">
                        <div class="mb-3">
                            <label class="mini-label">Código da Tabela</label>
                            <input type="text" id="display_codTabela" class="form-control bg-light border-0" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="mini-label">Nome da Tabela</label>
                            <input type="text" name="nomeTabela" id="edit_nomeTabela" class="form-control border shadow-sm" required>
                        </div>
                        {{-- NOVO CAMPO NA EDIÇÃO --}}
                        <div class="mb-3">
                            <label class="mini-label">Descrição</label>
                            <textarea name="descricao" id="edit_descricao" class="form-control border shadow-sm" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="mini-label">Cód. Tipo Pedido</label>
                            <input type="text" name="codTipoPedido" id="edit_codTipoPedido" class="form-control border shadow-sm">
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

    {{-- 3. MODAL EXCLUIR TABELA --}}
    <div class="modal fade" id="modalExcluirTabela" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">Excluir Tabela de Preço</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-0">Deseja realmente remover a tabela "<strong id="delete_nome_tabela" class="text-dark"></strong>" do sistema?</p>
                    <p class="text-muted small mt-2">Esta operação é irreversível e removerá também todos os vínculos de produtos a ela associados.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <form id="formExcluirTabela" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">Excluir Registro</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // Lógica do Modal de Edição
            const editButtons = document.querySelectorAll('.edit-tabela-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const codigo = this.getAttribute('data-codigo');
                    const nome = this.getAttribute('data-nome');
                    const descricao = this.getAttribute('data-descricao');
                    const tipoPedido = this.getAttribute('data-tipopedido');

                    document.getElementById('edit_codTabela').value = codigo;
                    document.getElementById('display_codTabela').value = codigo;
                    document.getElementById('edit_nomeTabela').value = nome;
                    document.getElementById('edit_descricao').value = (descricao === 'null' || !descricao) ? '' : descricao;
                    document.getElementById('edit_codTipoPedido').value = (tipoPedido === 'null' || !tipoPedido) ? '' : tipoPedido;
                });
            });

            // Lógica do Modal de Exclusão
            const deleteButtons = document.querySelectorAll('.delete-tabela-btn');
            const formExcluir = document.getElementById('formExcluirTabela');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const codigo = this.getAttribute('data-codigo');
                    const nome = this.getAttribute('data-nome');

                    document.getElementById('delete_nome_tabela').innerText = `${codigo} - ${nome}`;
                    formExcluir.action = `/tabela-precos/delete/${codigo}`;
                });
            });
        });
    </script>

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