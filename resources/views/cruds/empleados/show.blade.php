@extends('layouts.app')

@section('titulo', 'Detalle de ' . $empleado->nombre . ' - CicloDEC')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $empleado->nombre }}</h1>
            <p class="text-secondary small mb-0">{{ $empleado->cargo }} · {{ $empleado->telefono }} ·
                {{ $empleado->user->email ?? 'Sin correo' }}</p>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary rounded-pill px-4">← Volver a empleados</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom p-3">
            <h2 class="h6 fw-bold mb-0">Operaciones gestionadas ({{ $empleado->operaciones->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>N.º Operación</th>
                        <th>Cliente</th>
                        <th>Fecha solicitud</th>
                        <th>Tipo</th>
                        <th>Presupuesto</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($empleado->operaciones as $operacion)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $operacion->numero_operacion }}</td>
                            <td class="small">{{ $operacion->cliente->nombre ?? '—' }}</td>
                            <td class="small">{{ $operacion->fecha_solicitud->format('d/m/Y') }}</td>
                            <td class="small">{{ $operacion->tipo_operacion }}</td>
                            <td class="fw-semibold">L {{ number_format($operacion->presupuesto_total, 2) }}</td>
                            <td><span class="badge text-bg-light border text-dark">{{ $operacion->estado }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Este empleado todavía no tiene
                                operaciones asignadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
