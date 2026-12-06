<nav class="navbar navbar-expand-lg sticky-top bg-body border-bottom border-secondary-subtle py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ route('operaciones.index') }}">
            <i class="bi bi-recycle text-success fs-4"></i>
            <span>
                <img src="{{ asset('logohorizontal.png') }}"
                     alt="Logo de CicloDEC"
                     height="40"
                     style="width: auto;"
                     class="rounded-1 d-inline-block">
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuCliente" aria-controls="menuCliente" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuCliente">
            <ul class="navbar-nav mx-auto gap-lg-2 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('operaciones.*') ? 'active fw-semibold text-success' : '' }}"
                       href="{{ route('operaciones.index') }}">
                        Mis recolecciones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pagos.*') ? 'active fw-semibold text-success' : '' }}"
                       href="{{ route('pagos.index') }}">
                        Mis pagos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active fw-semibold text-success' : '' }}"
                       href="{{ route('profile.edit') }}">
                        Mi perfil
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <span class="small text-secondary fw-semibold me-lg-2">
                    {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4 w-100">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>