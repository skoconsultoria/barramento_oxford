<x-app-layout>
    <div class="d-flex flex-column" style="height: calc(100vh - 64px);">
        
        {{-- Cabeçalho Fixo --}}
        <div class="bg-white border-bottom shadow-sm" style="margin-top: -32px;">
            <div class="container-fluid px-4 pt-3 pb-3">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <a href="{{ route('representantes.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                    <div>
                        <h2 class="fw-bold mb-0 text-dark">Tabelas do Representante</h2>
                        <p class="text-muted small mb-0">Código: <span class="fw-bold text-primary">{{ $codRepres }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Listagem com Scroll --}}
        <div class="flex-grow-1 overflow-auto bg-gray-50">
            <div class="container-fluid px-4 py-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small fw-bold">
                                    <tr>
                                        <th class="px-4 py-3" style="width: 150px;">CÓD. TABELA</th>
                                        <th class="py-3">DESCRIÇÃO DA TABELA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- ATENÇÃO AQUI: Mudamos de $representantes para $tabelas --}}
                                    @forelse($tabelas as $tabela)
                                        <tr>
                                            <td class="px-4 fw-bold text-primary">
                                                {{ $tabela->codTabela }}
                                            </td>
                                            <td class="fw-semibold text-dark">
                                                {{ $tabela->descricao ?? 'Tabela sem descrição' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-5 text-muted">
                                                <i class="bi bi-tag fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhuma tabela vinculada a este representante.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>