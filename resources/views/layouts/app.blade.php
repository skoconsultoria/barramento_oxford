<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body { overflow-x: hidden; font-family: 'Inter', sans-serif; }

        .main-wrapper { display: flex; width: 100%; min-height: 100vh; }

        .content-area { 
            flex-grow: 1; 
            display: flex; 
            flex-direction: column; 
            min-width: 0; 
            transition: all 0.3s ease;
        }

        /* NAVBAR */
        .navbar .container-fluid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: nowrap;
        }

        /* --- SIDEBAR CUSTOM --- */
        .sidebar {
            width: 250px;
            min-width: 250px;
            transition: all 0.3s ease;
            z-index: 1050;
        }

        /* ESTADO COLAPSADO */
        .sidebar.collapsed {
            width: 70px !important;
            min-width: 70px !important;
        }

        .sidebar.collapsed .menu-text, 
        .sidebar.collapsed .rotate-icon,
        .sidebar.collapsed .sidebar-header small,
        .sidebar.collapsed .sidebar-footer small,
        .sidebar.collapsed .collapse.show,
        .sidebar.collapsed .collapse {
            display: none !important;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center !important;
            padding: 10px 0 !important;
        }

        .sidebar.collapsed .sidebar-header h5 {
            font-size: 0.7rem;
            text-align: center;
        }
    </style>
    
    {{-- Para CSS específicos de cada página --}}
    @stack('styles')
</head>

<body>

    <div class="main-wrapper">
        @include('layouts.sidebar')

        <div class="content-area">
            @include('layouts.navigation')

            @isset($header)
                <div class="bg-light border-bottom p-3">
                    {{ $header }}
                </div>
            @endisset

            <main class="p-4">
                {{-- Removi o container-fluid interno caso sua view já tenha um, 
                     evitando padding duplo --}}
                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('toggleSidebar');
            const sidebar = document.querySelector('.sidebar');

            if (btn && sidebar) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    sidebar.classList.toggle('collapsed');
                });
            }

            // CORREÇÃO CRÍTICA: Interceptar cliques na sidebar colapsada
            document.addEventListener('click', function (e) {
                if (sidebar && sidebar.classList.contains('collapsed') && sidebar.contains(e.target)) {
                    const isLink = e.target.closest('a');
                    
                    if (!isLink) {
                        e.preventDefault();
                        e.stopPropagation();
                    } 
                    else if (isLink.hasAttribute('data-bs-toggle')) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                }
            }, true);
        });
    </script>
</body>
</html>