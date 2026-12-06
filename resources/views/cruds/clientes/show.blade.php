@extends('layouts.app')

@section('titulo', 'Historial de ' . $cliente->nombre . ' - CicloDEC')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $cliente->nombre }}</h1>
            <p class="text-secondary small mb-0">
                {{ $cliente->tipo_cliente }}
                @if ($cliente->nombre_empresa)
                    · {{ $cliente->nombre_empresa }}
                @endif
                · {{ $cliente->telefono }} · {{ $cliente->correo_electronico }}
            </p>
        </div>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary rounded-pill px-4">← Volver a clientes</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom p-3">
            <h2 class="h6 fw-bold mb-0">Operaciones realizadas ({{ $cliente->operaciones->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>N.º Operación</th>
                        <th>Fecha solicitud</th>
                        <th>Tipo / Paquete</th>
                        <th>Presupuesto</th>
                        <th>Pagado</th>
                        <th>Saldo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cliente->operaciones as $operacion)
                        @php
                            $pagado = $operacion->pagos->sum('monto');
                            $saldo = max(0, $operacion->presupuesto_total - $pagado);
                        @endphp
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $operacion->numero_operacion }}</td>
                            <td class="small">{{ $operacion->fecha_solicitud->format('d/m/Y') }}</td>
                            <td class="small">
                                <div class="fw-semibold">{{ $operacion->tipo_operacion }}</div>
                                <div class="text-secondary">{{ $operacion->paquete->nombre ?? 'Sin paquete' }}</div>
                            </td>
                            <td class="fw-semibold">L {{ number_format($operacion->presupuesto_total, 2) }}</td>
                            <td class="text-success">L {{ number_format($pagado, 2) }}</td>
                            <td class="fw-bold {{ $saldo > 0 ? 'text-danger' : 'text-success' }}">L
                                {{ number_format($saldo, 2) }}</td>
                            <td><span class="badge text-bg-light border text-dark">{{ $operacion->estado }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Este cliente todavía no tiene
                                operaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
