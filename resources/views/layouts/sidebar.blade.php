<div class="sidebar d-flex flex-column">

    {{-- HEADER --}}
    <div class="sidebar-header text-center text-md-start">
        <h5 class="mb-0 menu-text fw-bold">Sistema</h5>
        <small class="menu-text opacity-75">Painel administrativo</small>
    </div>

    {{-- MENU --}}
    <div class="flex-grow-1 overflow-auto sidebar-scroll">
        <ul class="nav nav-pills flex-column p-2">

            @foreach($menus as $menu)

                @php
                    $hasChildren = $menu->children->count();
                    $isActive = request()->routeIs($menu->rota) 
                                || $menu->children->contains(fn($c) => request()->routeIs($c->rota));
                    $collapseId = 'menu-' . $menu->id;
                    
                    // Define um ícone padrão se não vier do banco
                    $icon = $menu->icone ?? ($hasChildren ? 'bi-folder' : 'bi-circle');
                @endphp

                <li class="nav-item">

                    {{-- COM SUBMENU --}}
                    @if($hasChildren)

                        <a
                            class="nav-link d-flex justify-content-between align-items-center {{ $isActive ? 'active' : '' }}"
                            data-bs-toggle="collapse"
                            href="#{{ $collapseId }}"
                            role="button"
                            aria-expanded="{{ $isActive ? 'true' : 'false' }}"
                        >
                            <span class="d-flex align-items-center">
                                <i class="bi {{ $icon }} fs-5"></i>
                                <span class="menu-text ms-2">
                                    {{ $menu->nome }}
                                </span>
                            </span>

                            <i class="bi bi-chevron-down rotate-icon menu-text small"></i>
                        </a>

                        <div class="collapse {{ $isActive ? 'show' : '' }}" id="{{ $collapseId }}">
                            <ul class="nav flex-column ms-3 mt-1">
                                @foreach($menu->children as $child)
                                    <li class="nav-item">
                                        <a href="{{ route($child->rota) }}"
                                           class="nav-link small d-flex align-items-center {{ request()->routeIs($child->rota) ? 'active' : '' }}">
                                            
                                            <i class="bi bi-dot fs-4"></i>
                                            <span class="menu-text">
                                                {{ $child->nome }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    @else

                        {{-- SEM SUBMENU --}}
                        <a href="{{ route($menu->rota) }}"
                           class="nav-link d-flex align-items-center {{ $isActive ? 'active' : '' }}">

                            <i class="bi {{ $icon }} fs-5"></i>

                            <span class="menu-text ms-2">
                                {{ $menu->nome }}
                            </span>
                        </a>

                    @endif

                </li>

            @endforeach

        </ul>
    </div>

    {{-- FOOTER --}}
    <div class="sidebar-footer">
        <div class="menu-text">
            <small class="opacity-75">Logado como</small><br>
            <span class="fw-bold text-truncate d-block">{{ Auth::user()->name ?? 'Usuário' }}</span>
        </div>
    </div>

</div>