<nav class="navbar navbar-expand-lg sticky-top bg-body border-bottom border-secondary-subtle py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ route('sitios.inicio') }}">
            <i class="bi bi-recycle text-success fs-4"></i>
            <span>
                <img src="{{ asset('logohorizontal.png') }}"
                     alt="Logo de CicloDEC"
                     height="40"
                     style="width: auto;"
                     class="rounded-1 d-inline-block">
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuLanding" aria-controls="menuLanding" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuLanding">
            <ul class="navbar-nav mx-auto gap-lg-2 my-2 my-lg-0">
                {{-- Secciones dentro de la landing --}}
                <li class="nav-item"><a class="nav-link" href="#heroInicioCicloDEC">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>

                {{-- Páginas aparte --}}
                <li class="nav-item"><a class="nav-link" href="{{ route('sitios.materiales') }}">Materiales</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('sitios.paquetes.index') }}">Paquetes</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('sitios.contacto') }}">Contacto</a></li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-4">Iniciar sesión</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-4">Crear cuenta</a>
                @endif
            </div>
        </div>
    </div>
</nav>