<x-app-layout>
    {{-- Container Principal: Trava a altura na tela --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Filtros (Ajuste de margem para colar no topo e largura fluida) --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -32px;">
            <div class="container-fluid px-4 pt-3 pb-2"> {{-- Fluido com respiro lateral --}}
                <div class="mb-3">
                    <h2 class="fw-bold mb-0 text-dark">Consulta de Representantes</h2>
                    <p class="text-muted small mb-0">Gerencie e localize representantes na base de dados</p>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2"> {{-- Padding reduzido para ganhar espaço vertical --}}
                        <form action="{{ route('representantes.index') }}" method="GET" class="d-flex align-items-end gap-2 flex-nowrap">
                            
                            {{-- CÓDIGO --}}
                            <div style="flex: 0 0 120px;">
                                <label class="mini-label">CÓDIGO</label>
                                <input type="text" name="codRepresentante" class="form-control border-0 shadow-sm" value="{{ request('codRepresentante') }}">
                            </div>

                            {{-- NOME DO REPRESENTANTE (O "Elástico" do formulário) --}}
                            <div class="flex-grow-1">
                                <label class="mini-label">NOME DO REPRESENTANTE</label>
                                <input type="text" name="nome" class="form-control border-0 shadow-sm" value="{{ request('nome') }}">
                            </div>

                            {{-- BOTÕES --}}
                            <div class="d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                                    <i class="bi bi-search"></i>
                                </button>
                                <a href="{{ route('representantes.index') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
                                    <i class="bi bi-x-circle me-1"></i> Limpar
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ÁREA DE SCROLL: 100% de largura --}}
        <div class="flex-grow-1 overflow-auto bg-gray-50">
            <div class="container-fluid px-4 py-4"> {{-- Alinhado perfeitamente com o cabeçalho --}}
                <div class="card border-0 shadow-sm rounded-4 d-flex flex-column">
                    <div class="card-body p-0 flex-grow-1">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold sticky-top" style="top: 0; z-index: 10;">
                                    <tr>
                                        {{-- 1ª Coluna: AÇÕES --}}
                                        <th class="px-4 py-3 text-center" style="width: 100px;">AÇÕES</th>
                                        <th class="py-3" style="width: 150px;">CÓDIGO</th>
                                        <th class="py-3">NOME</th>
                                        <th class="px-4 py-3 text-end" style="width: 250px;">ATUALIZAÇÃO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($representantes as $representante)
                                        <tr>
                                            {{-- Botão de Ação na primeira coluna --}}
                                            <td class="px-4 text-center">
                                                <a href="{{ route('representantes.tabelas', ['codRepres' => $representante->codRepres, 'codEmpresa' => $representante->codEmpresa]) }}" 
                                                class="btn btn-sm btn-light border rounded-pill shadow-sm"
                                                title="Ver Tabelas de Preço"
                                                style="padding: 0.25rem 0.8rem;">
                                                    <i class="bi bi-tags-fill text-primary"></i>
                                                </a>
                                            </td>

                                            <td class="fw-bold text-primary text-nowrap">
                                                {{ $representante->codRepres }}
                                            </td>
                                            
                                            <td class="fw-semibold text-dark text-nowrap">
                                                {{ $representante->nome }}
                                            </td>

                                            <td class="px-4 text-end text-muted small text-nowrap">
                                                @if($representante->dataIntegracao)
                                                    <i class="bi bi-clock-history me-1"></i>
                                                    {{ \Carbon\Carbon::parse($representante->dataIntegracao)->format('d/m/Y H:i') }}
                                                @else
                                                    <span class="text-opacity-25">---</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhum representante encontrado.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    {{-- Paginação sempre visível na base --}}
                    @if($representantes->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $representantes->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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