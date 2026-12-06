@php
    $enInicio = request()->routeIs('sitios.inicio');
@endphp

<nav id="barraNavegacionPublicaCicloDEC" class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success fs-4 d-flex align-items-center gap-2"
            href="{{ $enInicio ? '#inicio' : route('sitios.inicio') }}">
            <img src="{{ asset('LOGO CICLODEC/circulito_Transparent.png') }}" alt="Logo de CicloDEC" height="40"
                style="width: auto;" class="rounded-1 d-inline-block">
            <span>CicloDEC</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#menuNavegacionPublicoCicloDEC" aria-controls="menuNavegacionPublicoCicloDEC"
            aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavegacionPublicoCicloDEC">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                {{-- Secciones con scroll dentro de Inicio --}}
                <li class="nav-item">
                    <a class="nav-link {{ $enInicio ? 'active fw-semibold text-success' : '' }}" data-seccion="inicio"
                        href="{{ $enInicio ? '#inicio' : route('sitios.inicio') }}">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-seccion="nosotros"
                        href="{{ $enInicio ? '#nosotros' : route('sitios.inicio') . '#nosotros' }}">
                        Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-seccion="servicios"
                        href="{{ $enInicio ? '#servicios' : route('sitios.inicio') . '#servicios' }}">
                        Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-seccion="galeria"
                        href="{{ $enInicio ? '#galeria' : route('sitios.inicio') . '#galeria' }}">
                        Galería
                    </a>
                </li>

                {{-- Vistas independientes (cambio de ruta) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.materiales') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.materiales') }}">
                        Materiales
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.paquetes.*') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.paquetes.index') }}">
                        Paquetes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.contacto') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.contacto') }}">
                        Contacto
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-3">Iniciar sesión</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-success rounded-pill px-3">Registrarse</a>
                    @endif
                @else
                    @if (auth()->user()->esCliente())
                        <a href="{{ route('operaciones.index') }}" class="btn btn-success rounded-pill px-3">Mis
                            recolecciones</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-success rounded-pill px-3">Ir al panel</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-3 w-100">Cerrar sesión</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>
