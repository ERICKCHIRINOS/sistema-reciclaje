<nav class="navbar navbar-expand-lg sticky-top bg-body border-bottom border-secondary-subtle py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}">
            <i class="bi bi-recycle text-success fs-4"></i>
            <span>
<img src="{{ asset('logohorizontal.png') }}"
     alt="Logo de CicloDEC"
     height="40"
     style="width: auto;"
     class="rounded-1 d-inline-block">
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuAdmin">
            <ul class="navbar-nav mx-auto gap-lg-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('dashboard') ? route('dashboard') : '#dashboard' }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-primary" href="{{ Route::has('empleados.index') ? route('empleados.index') : '#empleados' }}">Empleados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('clientes.index') ? route('clientes.index') : '#clientes' }}">Clientes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('materiales.index') ? route('materiales.index') : '#materiales' }}">Materiales</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('equipos.index') ? route('equipos.index') : '#equipos' }}">Equipos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('paquetes.index') ? route('paquetes.index') : '#paquetes' }}">Paquetes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('operaciones.index') ? route('operaciones.index') : '#operaciones' }}">Operaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('pagos.index') ? route('pagos.index') : '#pagos' }}">Pagos</a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-4 w-100">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="#salir" class="btn btn-outline-danger rounded-pill px-4">Cerrar sesión</a>
                @endif
            </div>
        </div>
    </div>
</nav>