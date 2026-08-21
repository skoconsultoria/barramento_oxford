<div class="modal-header bg-light border-bottom-0 pt-4 px-4" style="border-top: 5px solid #0d6efd; border-radius: 12px 12px 0 0;">
    <div class="d-flex align-items-center">
        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
            <i class="bi bi-person-vcard-fill text-primary fs-4"></i>
        </div>
        <div>
            <h5 class="modal-title fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">
                DETALHES COMPLETOS
            </h5>
            <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem;">Sincronizado com Banco de Dados</small>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4">
    <div class="row g-3">
        @forelse($labels as $coluna => $label)
            <div class="col-md-4 col-sm-6">
                <div class="p-3 border rounded-3 bg-white h-100 shadow-sm border-start-0" style="border-left: 3px solid #0d6efd !important;">
                    <label class="text-primary fw-bold small text-uppercase d-block mb-1" style="font-size: 0.65rem; opacity: 0.8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $label }}
                    </label>
                    <div class="text-dark fw-medium" style="word-break: break-word; font-size: 0.9rem;">
                        @php
                            $valor = $cliente->$coluna;
                            
                            // Verifica se o valor parece uma data (formato YYYY-MM-DD)
                            // e tenta formatar se não estiver vazio
                            if (!empty($valor) && (preg_match('/^\d{4}-\d{2}-\d{2}/', $valor))) {
                                try {
                                    $valor = \Carbon\Carbon::parse($valor)->format('d/m/Y H:i:s');
                                } catch (\Exception $e) {
                                    // Se falhar na conversão, mantém o valor original
                                }
                            }
                        @endphp
                        
                        {{ $valor ?? '---' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-exclamation-triangle text-warning fs-1"></i>
                <p class="text-muted mt-2">Nenhum campo com comentário foi encontrado no banco.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal-footer bg-light border-top-0 rounded-bottom-3">
    <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">FECHAR</button>
</div>