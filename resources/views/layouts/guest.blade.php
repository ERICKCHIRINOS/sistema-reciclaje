<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CicloDEC') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-4 px-3">
            <div class="mb-3">
                <a href="{{ url('/') }}" class="text-decoration-none text-success fw-bold fs-4 d-inline-flex align-items-center gap-2">
                    <img src="{{ asset('LOGO CICLODEC/circulito_Transparent.png') }}"
                         alt="Logo de CicloDEC"
                         height="40"
                         style="width: auto;"
                         class="rounded-1 d-inline-block">
                    <span>CicloDEC</span>
                </a>
            </div>

            <div class="card w-100" style="max-width: 420px;">
                <div class="card-body p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>