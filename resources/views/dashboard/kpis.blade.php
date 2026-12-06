{{-- Encabezado --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Panel de Control — CicloDEC</h1>
        <p class="text-secondary small mb-0">
            Bienvenido, <strong>{{ auth()->user()->name }}</strong> · Resumen general de operaciones, ingresos y recursos.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('operaciones.index') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
            Ver Operaciones
        </a>
        <a href="{{ route('pagos.index') }}" class="btn btn-outline-dark rounded-pill px-4">
            Ver Pagos
        </a>
    </div>
</div>

{{-- 8 Tarjetas Estadísticas --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Clientes registrados</div>
                <div class="h2 fw-bold text-dark my-1">{{ $clientes_count }}</div>
                <a href="{{ route('clientes.index') }}" class="small text-success text-decoration-none">Gestionar clientes →</a>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Total operaciones</div>
                <div class="h2 fw-bold text-dark my-1">{{ $operaciones_count }}</div>
                <span class="small text-secondary">Histórico activo</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Pendientes</div>
                <div class="h2 fw-bold text-warning my-1">{{ $operaciones_pendientes_count }}</div>
                <span class="small text-secondary">Por programar</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">En proceso</div>
                <div class="h2 fw-bold text-primary my-1">{{ $operaciones_proceso_count }}</div>
                <span class="small text-secondary">En ejecución actual</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Ingresos recaudados</div>
                <div class="h4 fw-bold text-success my-1">L {{ number_format($ingresos_sum, 2) }}</div>
                <span class="small text-secondary">Operaciones activas</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-danger">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Saldo pendiente</div>
                <div class="h4 fw-bold text-danger my-1">L {{ number_format($saldo_pendiente_sum, 2) }}</div>
                <span class="small text-secondary">Por cobrar</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Materiales activos</div>
                <div class="h2 fw-bold text-dark my-1">{{ $materiales_activos_count }}</div>
                <a href="{{ route('materiales.index') }}" class="small text-success text-decoration-none">Ver catálogo →</a>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-secondary small fw-semibold">Equipos disponibles</div>
                <div class="h2 fw-bold text-dark my-1">{{ $equipos_disponibles_count }}</div>
                <a href="{{ route('equipos.index') }}" class="small text-success text-decoration-none">Ver inventario →</a>
            </div>
        </div>
    </div>
</div>