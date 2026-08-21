<x-app-layout>
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-0 text-dark">Logs de Importação</h2>
                <p class="text-muted small mb-0">
                    Origem: <strong>{{ $origem }}</strong> | Pedido: <strong>{{ $codPedido }}</strong>
                </p>
            </div>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small fw-bold">
                            <tr>
                                <th class="px-4 py-3">CRIADO EM</th>
                                <th class="px-4 py-3">PEDIDO UUID</th>
                                <th class="px-4 py-3">MENSAGEM</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td class="px-4 text-nowrap small text-muted">
                                        {{ !empty($log->criado_em) ? \Carbon\Carbon::parse($log->criado_em)->format('d/m/Y H:i:s') : '---' }}
                                    </td>
                                    <td class="px-4 text-nowrap font-monospace text-primary">
                                        {{ $log->pedido_UUID ?? '---' }}
                                    </td>
                                    <td class="px-4 text-break">
                                        {{ $log->mensagem }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        Nenhum log encontrado para este pedido.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>