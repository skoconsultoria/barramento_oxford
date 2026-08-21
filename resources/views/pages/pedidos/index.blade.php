<x-app-layout>
    {{-- Container Principal: Ocupa a tela toda --}}
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- ÁREA FIXA: Filtros (Fluido e colado no topo) --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -35px;">
            <div class="container-fluid px-4 pt-3 pb-2"> {{-- container-fluid para 100% de largura --}}
                
                {{-- MENSAGENS DE FEEDBACK (SUCCESS / ERROR) --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-2 py-2" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-2 py-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="mb-3">
                    <h2 class="fw-bold mb-0 text-dark">Consulta de Pedidos</h2>
                    <p class="text-muted small mb-0">Filtre e localize registros na base de dados</p>
                </div>

                <div class="card border-0 bg-light rounded-4 w-100">
                    <div class="card-body p-2">
                        <form action="{{ route('pedidos.index') }}" method="GET" class="d-flex align-items-end gap-2 flex-wrap flex-md-nowrap">
                            
                            {{-- CÓDIGO - Largura fixa pequena --}}
                            <div style="flex: 0 0 100px;">
                                <label class="mini-label">CÓDIGO</label>
                                <input type="text" name="codPedido" class="form-control border-0 shadow-sm" value="{{ request('codPedido') }}">
                            </div>

                            {{-- NOME / RAZÃO SOCIAL - Estica para ocupar o máximo de espaço --}}
                            <div class="flex-grow-1">
                                <label class="mini-label">NOME / RAZÃO SOCIAL</label>
                                <input type="text" name="nomeCliente" class="form-control border-0 shadow-sm" value="{{ request('nomeCliente') }}">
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
                                <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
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
                                        <th class="px-4 py-3">CÓD. PEDIDO</th>
                                        <th class="py-3 text-center">EMPRESA</th>
                                        <th class="px-4 py-3">COD. ERP</th> 
                                        <th class="px-4 py-3">CÓD. CLIENTE</th>
                                        <th class="py-3">RAZÃO SOCIAL</th>
                                        <th class="py-3 text-center">ORIGEM</th>
                                        <th class="py-3 text-center">STATUS</th>
                                        <th class="px-4 py-3 text-end">ATUALIZAÇÃO</th>  
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pedidos as $pedido)
                                        @php
                                            $isIntegrado = trim($pedido->statusIntegracap) === 'Integrado';
                                        @endphp
                                        <tr>
                                            <td class="text-center text-nowrap">
                                                {{-- BOTÃO VER LOGS --}}
                                                <a href="{{ route('pedidos.logs', ['origem' => $pedido->origem, 'codPedido' => $pedido->codPedido]) }}" 
                                                   class="btn btn-sm btn-info text-white" 
                                                   title="Ver Logs de Importação">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                {{-- BOTÃO REPROCESSAR / REENVIAR --}}
                                                <form action="{{ route('pedidos.reprocessar') }}" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Deseja reenviar o pedido {{ $pedido->codPedido }}?');">
                                                    @csrf
                                                    <input type="hidden" name="origem" value="{{ $pedido->origem }}">
                                                    <input type="hidden" name="codEmpresa" value="{{ $pedido->codEmpresa }}">
                                                    <input type="hidden" name="codPedido" value="{{ $pedido->codPedido }}">
                                                    
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-warning text-dark" 
                                                            title="{{ $isIntegrado ? 'Pedido já integrado' : 'Reenviar Pedido' }}" 
                                                            {{ $isIntegrado ? 'disabled' : '' }}>
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="px-4 fw-bold text-primary text-nowrap">{{ $pedido->codPedido }}</td>
                                            <td class="text-nowrap small text-muted text-center fw-semibold">{{ $pedido->codEmpresa ?? '---' }}</td>
                                            <td class="px-4 text-muted small text-nowrap">{{ $pedido->pedido_UUID ?? '---' }}</td>
                                            <td class="px-4 fw-bold text-primary text-nowrap">{{ $pedido->codCliente }}</td>
                                            <td class="fw-semibold text-dark text-nowrap">{{ $pedido->nomeCliente }}</td>
                                            <td class="text-nowrap small text-muted text-center">{{ $pedido->origem }}</td>
                                            
                                            {{-- Campo corrigido para statusIntegracap --}}
                                            <td class="text-nowrap text-center">
                                                @switch(trim($pedido->statusIntegracap))
                                                    @case('Novo')
                                                        {{-- Novo = Azul --}}
                                                        <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-plus-circle-fill me-1"></i> Novo
                                                        </span>
                                                        @break

                                                    @case('Criado')
                                                        {{-- Criado = Verde --}}
                                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-file-earmark-plus me-1"></i> Criado
                                                        </span>
                                                        @break

                                                    @case('Em fila')
                                                        {{-- Em fila = Amarelo --}}
                                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-hourglass-split me-1"></i> Em fila
                                                        </span>
                                                        @break

                                                    @case('Processando')
                                                        {{-- Processando = Marrom (Customizado para contraste) --}}
                                                        <span class="badge px-3 py-2 rounded-pill shadow-sm text-white" style="background-color: #8B4513;">
                                                            <i class="bi bi-gear-fill me-1"></i> Processando
                                                        </span>
                                                        @break

                                                    @case('Integrado')
                                                        {{-- Integrado = Preto --}}
                                                        <span class="badge bg-black text-white px-3 py-2 rounded-pill shadow-sm" style="background-color: #000000;">
                                                            <i class="bi bi-check-circle-fill me-1"></i> Integrado
                                                        </span>
                                                        @break

                                                    @case('Erro')
                                                        {{-- Erro = Vermelho --}}
                                                        <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Erro
                                                        </span>
                                                        @break

                                                    @default
                                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">
                                                            <i class="bi bi-dash-circle me-1"></i> {{ $pedido->statusIntegracap ?? '---' }}
                                                        </span>
                                                @endswitch
                                            </td>

                                            <td class="px-4 text-end text-muted small text-nowrap">
                                                @if($pedido->dataAtualizacao)
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ \Carbon\Carbon::parse($pedido->dataAtualizacao)->format('d/m/Y H:i') }}
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="text-center py-5 text-muted">Nenhum pedido encontrado.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($pedidos->hasPages())
                        <div class="card-footer bg-white border-0 py-3 mt-auto">
                            {{ $pedidos->links('pagination::bootstrap-5') }}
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
        <script src="{{ asset('js/pedidos-detalhes.js') }}?v={{ time() }}"></script>
    @endpush
</x-app-layout>