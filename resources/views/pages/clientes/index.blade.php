<x-app-layout>
    {{-- Container Principal: Ocupa a tela toda --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Filtros (Fluido e colado no topo) --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -35px;">
            <div class="container-fluid px-4 pt-3 pb-2"> {{-- container-fluid para 100% de largura --}}
                <div class="mb-3">
                    <h2 class="fw-bold mb-0 text-dark">Consulta de Clientes</h2>
                    <p class="text-muted small mb-0">Filtre e localize registros na base de dados</p>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2">
                        <form action="{{ route('clientes.index') }}" method="GET" class="d-flex align-items-end gap-2 flex-wrap flex-md-nowrap">
                            
                            {{-- CÓDIGO - Largura fixa pequena --}}
                            <div style="flex: 0 0 100px;">
                                <label class="mini-label">CÓDIGO</label>
                                <input type="text" name="codCliente" class="form-control border-0 shadow-sm" value="{{ request('codCliente') }}">
                            </div>

                            {{-- NOME / RAZÃO SOCIAL - Estica para ocupar o máximo de espaço --}}
                            <div class="flex-grow-1">
                                <label class="mini-label">NOME / RAZÃO SOCIAL</label>
                                <input type="text" name="razaoSocial" class="form-control border-0 shadow-sm" value="{{ request('razaoSocial') }}">
                            </div>

                            {{-- UF - Largura fixa pequena --}}
                            <div style="flex: 0 0 90px;">
                                <label class="mini-label">UF</label>
                                <select name="uf" class="form-select border-0 shadow-sm">
                                    <option value="">Todos</option>
                                    @foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                                        <option value="{{ $uf }}" {{ request('uf') == $uf ? 'selected' : '' }}>{{ $uf }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- ORIGEM - Largura média --}}
                            <div style="flex: 0 0 160px;">
                                <label class="mini-label">ORIGEM</label>
                                <select name="origem" class="form-select border-0 shadow-sm">
                                    <option value="">Todos</option>
                                    @foreach($origens as $origem)
                                        <option value="{{ $origem }}" {{ request('origem') == $origem ? 'selected' : '' }}>{{ $origem }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- BOTÕES - Mantêm o tamanho mas acompanham a linha --}}
                            <div class="d-flex gap-2" style="flex: 0 0 auto;">
                                <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                                    <i class="bi bi-search"></i>
                                </button>
                                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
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
            <div class="container-fluid px-4 py-4"> {{-- container-fluid alinhado com o topo --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold sticky-top" style="top: 0; z-index: 10;">
                                    <tr>
                                        <th class="py-3 text-center">AÇÕES</th>
                                        <th class="px-4 py-3">CÓDIGO</th>
                                        <th class="py-3">RAZÃO SOCIAL</th>
                                        <th class="py-3">CNPJ</th>
                                        <th class="py-3">CIDADE</th>
                                        <th class="py-3 text-center">UF</th>
                                        <th class="py-3 text-center">ORIGEM</th>
                                        <th class="px-4 py-3 text-end">ATUALIZAÇÃO</th>  
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($clientes as $cliente)
                                        <tr>
                                            <td>
                                            <button class="btn btn-sm btn-info text-white btn-detalhes" 
                                                    data-cliente="{{ $cliente->codCliente }}" 
                                                    data-empresa="{{ $cliente->codEmpresa }}" 
                                                    data-origem="{{ $cliente->origem }}"
                                                    data-rota="clientes">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            </td>
                                            <td class="px-4 fw-bold text-primary text-nowrap">{{ $cliente->codCliente }}</td>
                                            <td class="fw-semibold text-dark text-nowrap">{{ $cliente->razaoSocial }}</td>
                                            <td class="text-nowrap small text-muted">{{ $cliente->cnpj }}</td>
                                            <td class="text-nowrap small text-muted">{{ $cliente->cidade }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark border fw-normal">{{ $cliente->uf }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-white text-primary border fw-semibold px-3" style="font-size: 0.75rem;">
                                                    {{ $cliente->origem ?? '---' }}
                                                </span>
                                            </td>
                                            <td class="px-4 text-end text-muted small text-nowrap">
                                                @if($cliente->dataAtualizacao)
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ \Carbon\Carbon::parse($cliente->dataAtualizacao)->format('d/m/Y H:i') }}
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-5 text-muted">Nenhum cliente encontrado.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($clientes->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $clientes->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalDetalhes" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body" id="conteudoDetalhes">
                    <div class="text-center">
                        <div class="spinner-border" role="status"></div>
                    </div>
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
        /* Garante que o cabeçalho da tabela não quebre o visual colado */
        .table thead th { 
            background-color: #f8f9fa !important; 
            border-bottom: 1px solid #dee2e6 !important; 
            white-space: nowrap;
        }
    </style>
    @push('scripts')
        <script src="{{ asset('js/clientes-detalhes.js') }}?v={{ time() }}"></script>
    @endpush
</x-app-layout>