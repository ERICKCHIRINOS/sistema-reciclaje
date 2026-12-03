<nav id="barraNavegacionPublicaCicloDEC" class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">

                <span>
<img src="{{ asset('LOGO CICLODEC/circulito_Transparent.png') }}"
     alt="Logo de CicloDEC"
     height="40"
     style="width: auto;"
     class="rounded-1 d-inline-block m-1">
     
            </span>
        </a>
        <a class="navbar-brand fw-bold text-success fs-4" href="{{ route('sitios.inicio') }}">
            CicloDEC
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#menuNavegacionPublicoCicloDEC" aria-controls="menuNavegacionPublicoCicloDEC"
            aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavegacionPublicoCicloDEC">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.inicio') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.inicio') }}">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.nosotros') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.nosotros') }}">
                        Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.servicios') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.servicios') }}">
                        Servicios
                    </a>
                </li>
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
                    <a class="nav-link {{ request()->routeIs('sitios.galeria') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.galeria') }}">
                        Galería
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sitios.contacto') ? 'active fw-semibold text-success' : '' }}"
                        href="{{ route('sitios.contacto') }}">
                        Contacto
                    </a>
                </li>
            </ul>

            <div class="d-flex">
                <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
                    data-bs-target="#modalSolicitudCicloDEC">
                    Solicitar recolección
                </button>
            </div>
        </div>
    </div>
</nav>
