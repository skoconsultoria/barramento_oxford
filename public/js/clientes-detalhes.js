/**
 * Sistema de Detalhes de Clientes
 * Gerencia a abertura do modal e busca de dados via chave composta
 */
document.addEventListener('DOMContentLoaded', function () {
    console.log("Arquivo clientes-detalhes.js carregado com sucesso!");

    document.addEventListener('click', function (e) {
        // Captura o clique no botão (ou no ícone dentro dele)
        const btn = e.target.closest('.btn-detalhes');
        
        if (btn) {
            e.preventDefault();
            
            // 1. Extração dos dados (Chave Tripla)
            const cliente = btn.getAttribute('data-cliente');
            const empresa = btn.getAttribute('data-empresa');
            const origem  = btn.getAttribute('data-origem');
            const rota    = btn.getAttribute('data-rota') || 'clientes';

            console.log("Iniciando busca:", { cliente, empresa, origem });

            // 2. Referências do Modal
            const modalElement = document.getElementById('modalDetalhes');
            const container = document.getElementById('conteudoDetalhes');

            if (!modalElement || !container) {
                console.error("Erro: Estrutura do modal não encontrada no HTML.");
                return;
            }

            // 3. Interface: Feedback visual de carregamento
            container.innerHTML = `
                <div class="text-center p-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Buscando informações no servidor...</p>
                </div>
            `;

            try {
                // 4. Abre o Modal (Padrão Bootstrap 5)
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                modal.show();

                // 5. Construção da URL com Query String (id + empresa + origem)
                const url = `/${rota}/${encodeURIComponent(cliente)}?codEmpresa=${encodeURIComponent(empresa)}&origem=${encodeURIComponent(origem)}`;

                // 6. Requisição AJAX
                fetch(url)
                    .then(response => {
                        if (!response.ok) throw new Error(`Erro ${response.status}`);
                        return response.text();
                    })
                    .then(html => {
                        container.innerHTML = html;
                    })
                    .catch(err => {
                        console.error("Erro na requisição:", err);
                        container.innerHTML = `
                            <div class="alert alert-danger m-3">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Erro ao carregar:</strong> Não foi possível localizar os detalhes deste registro.
                            </div>
                        `;
                    });
            } catch (error) {
                console.error("Erro ao manipular o modal:", error);
            }
        }
    });
});