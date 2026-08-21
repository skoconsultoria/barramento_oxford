<x-app-layout>
    {{-- Container Principal: Trava a altura na tela --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Filtros (Fluido e colado no topo) --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -35px;">
            <div class="container-fluid px-4 pt-3 pb-2">
                <div class="mb-3">
                    <h2 class="fw-bold mb-0 text-dark">Consulta de Produtos</h2>
                    <p class="text-muted small mb-0">Catálogo geral de itens e variações</p>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2">
                        <form action="{{ route('produtos.index') }}" method="GET" class="d-flex align-items-end gap-2 flex-nowrap">
                            
                            {{-- CÓDIGO / REFERÊNCIA --}}
                            <div style="flex: 0 0 180px;">
                                <label class="mini-label">CÓDIGO / REFERÊNCIA</label>
                                <input type="text" name="codReferencia" class="form-control border-0 shadow-sm" value="{{ request('codReferencia') }}">
                            </div>

                            {{-- DESCRIÇÃO DO ITEM (Ocupa o espaço restante) --}}
                            <div class="flex-grow-1">
                                <label class="mini-label">DESCRIÇÃO DO ITEM</label>
                                <input type="text" name="descricao" class="form-control border-0 shadow-sm" value="{{ request('descricao') }}">
                            </div>

                            {{-- BOTÕES --}}
                            <div class="d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                                    <i class="bi bi-search"></i>
                                </button>
                                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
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
            <div class="container-fluid px-4 py-4">
                <div class="card border-0 shadow-sm rounded-4 d-flex flex-column">
                    <div class="card-body p-0 flex-grow-1">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold sticky-top" style="top: 0; z-index: 10;">
                                    <tr>
                                        <th class="px-4 py-3">CÓDIGO</th>
                                        <th class="py-3">DESCRIÇÃO</th>
                                        <th class="py-3 text-center">MARCA</th>
                                        <th class="py-3 text-center">LINHA</th>
                                        <th class="px-4 py-3 text-center">DECORAÇÃO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($produtos as $produto)
                                        <tr>
                                            <td class="px-4 fw-bold text-primary text-nowrap">
                                                {{ $produto->codReferencia }}
                                            </td>
                                            <td class="fw-semibold text-dark">
                                                {{ $produto->descricao }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-white text-dark border fw-normal">{{ $produto->nomeMarca }}</span>
                                            </td>
                                            <td class="text-center text-muted small text-nowrap">
                                                {{ $produto->nomeLinha }}
                                            </td>
                                            <td class="px-4 text-center text-muted small text-nowrap">
                                                {{ $produto->nomeDecoracao }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhum produto encontrado.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    @if($produtos->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $produtos->links('pagination::bootstrap-5') }}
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