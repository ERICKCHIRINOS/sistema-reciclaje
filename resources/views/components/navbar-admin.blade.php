<nav class="navbar navbar-expand-lg sticky-top bg-body border-bottom border-secondary-subtle py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <i class="bi bi-recycle text-success fs-4"></i>
            <span>
                <img src="{{ asset('logohorizontal.png') }}"
                     alt="Logo de CicloDEC"
                     height="40"
                     style="width: auto;"
                     class="rounded-1 d-inline-block">
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuEmpleado" aria-controls="menuEmpleado" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuEmpleado">
            <ul class="navbar-nav mx-auto gap-lg-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold text-success' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('empleados.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('empleados.index') }}">Empleados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('clientes.index') }}">Clientes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('materiales.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('materiales.index') }}">Materiales</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('equipos.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('equipos.index') }}">Equipos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('paquetes.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('paquetes.index') }}">Paquetes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('operaciones.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('operaciones.index') }}">Operaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pagos.*') ? 'active fw-semibold text-success' : '' }}" href="{{ route('pagos.index') }}">Pagos</a>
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