<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            body {
                background-color: #f8f9fa; /* Um cinza claro similar ao original */
            }
            .auth-card {
                max-width: 450px;
                width: 100%;
            }
            /* Controle fixo para a logo não ficar gigante */
            .auth-logo {
                width: 80px; 
                height: auto;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row min-vh-100 d-flex justify-content-center align-items-center">
                <div class="auth-card">
                    
                    <div class="text-center mb-4">
                        <a href="/">
                            {{-- Aplicando estilo direto para garantir o tamanho --}}
                            <img src="{{ asset('images/LOGO_GRUPO OXFORD-01.jpg') }}" alt="Logo" class="mx-auto" style="max-height: 100px; width: auto;">
                        </a>
                    </div>

                    <div class="card shadow border-0 p-4 rounded-3">
                        {{ $slot }}
                    </div>

                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>