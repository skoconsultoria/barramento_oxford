<x-app-layout>
    {{-- Se o seu app.blade tiver uma variável $header, preenchemos ela aqui --}}
    <x-slot name="header">
        <h2 class="h4 font-weight-bold mb-0">
            {{ __('Página Inicial') }}
        </h2>
    </x-slot>

    <div class="py-5">
        <div class="card shadow-sm">
            <div class="card-body text-center p-5">
                <h1 class="display-5 fw-bold text-dark">Bem-vindo ao {{ config('app.name') }}</h1>
                <p class="lead mb-4">Esta tela agora usa o mesmo Bootstrap e CSS da sua área interna.</p>

                <hr class="my-4">

                @if (Route::has('login'))
                    <div class="d-flex justify-content-center gap-3">
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn-primary btn-lg">Acessar Painel</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Entrar</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Criar Conta</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>