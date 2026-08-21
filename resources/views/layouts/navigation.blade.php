<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3">

    <div class="container-fluid">

        {{-- BOTÃO TOGGLE SIDEBAR --}}
        <button class="btn btn-outline-secondary me-3" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-flex align-items-center">
            {{-- BOTÃO COLAPSE --}}
            <span class="navbar-brand mb-0">Painel de Integrações</span>
        </div>

        <div class="ms-auto d-flex align-items-center">

            <span class="me-3">
                {{ Auth::user()?->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm">
                    Sair
                </button>
            </form>

        </div>

    </div>

</nav>