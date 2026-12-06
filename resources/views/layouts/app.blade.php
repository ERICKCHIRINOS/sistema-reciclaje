<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('titulo', 'CicloDEC - Panel')</title>

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light text-dark min-vh-100 d-flex flex-column">

    {{-- Navbar automático según el rol del usuario --}}
    @auth
        @if (auth()->user()->esAdministrador())
            <x-navbar-admin />
        @elseif (auth()->user()->esEmpleado())
            <x-navbar-empleado />
        @else
            <x-navbar-cliente />
        @endif
    @endauth

    @isset($header)
        <header class="bg-white border-bottom py-3">
            <div class="container">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="flex-grow-1 py-4">
        <div class="container">
            {{ $slot ?? '' }}
            @yield('contenido')
        </div>
    </main>

    @stack('scripts')
</body>
</html>