@extends('layouts.app')

@section('titulo', 'Operación ' . $operacion->numero_operacion . ' - CicloDEC')

@section('contenido')
    @php
        $total_pagado = $operacion->totalPagado();
        $saldo_pendiente = $operacion->saldoPendiente();
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Operación {{ $operacion->numero_operacion }}</h1>
            <p class="text-secondary small mb-0">
                Estado: <strong>{{ $operacion->estado }}</strong> ·
                Cliente: <strong>{{ $operacion->cliente->nombre ?? '—' }}</strong>
            </p>
        </div>
        <a href="{{ route('operaciones.index') }}" class="btn btn-outline-secondary rounded-pill px-4">← Volver a
            operaciones</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-secondary">Presupuesto total</div>
                <div class="h4 fw-bold mb-0">L {{ number_format($operacion->presupuesto_total, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-secondary">Total pagado</div>
                <div class="h4 fw-bold text-success mb-0">L {{ number_format($total_pagado, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-secondary">Saldo pendiente</div>
                <div class="h4 fw-bold {{ $saldo_pendiente > 0 ? 'text-danger' : 'text-success' }} mb-0">
                    L {{ number_format($saldo_pendiente, 2) }}
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Detalles de la operación</h2>
            <div class="row g-3 small">
                <div class="col-md-3"><span
                        class="text-secondary d-block">Tipo:</span><strong>{{ $operacion->tipo_operacion }}</strong></div>
                <div class="col-md-3"><span
                        class="text-secondary d-block">Paquete:</span><strong>{{ $operacion->paquete->nombre ?? 'Ninguno' }}</strong>
                </div>
                <div class="col-md-3"><span class="text-secondary d-block">Fecha
                        solicitud:</span><strong>{{ $operacion->fecha_solicitud->format('d/m/Y') }}</strong></div>
                <div class="col-md-3"><span class="text-secondary d-block">Fecha
                        recolección:</span><strong>{{ $operacion->fecha_recoleccion ? $operacion->fecha_recoleccion->format('d/m/Y') : 'Por definir' }}</strong>
                </div>
                <div class="col-md-6"><span
                        class="text-secondary d-block">Ubicación:</span><strong>{{ $operacion->ubicacion }}</strong></div>
                <div class="col-md-6"><span class="text-secondary d-block">Empleado
                        asignado:</span><strong>{{ $operacion->empleado->nombre ?? 'Sin asignar' }}</strong></div>
                <div class="col-12"><span class="text-secondary d-block">Descripción:</span>{{ $operacion->descripcion }}
                </div>
                @if ($operacion->observaciones)
                    <div class="col-12"><span
                            class="text-secondary d-block">Observaciones:</span>{{ $operacion->observaciones }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-bottom p-3">
            <h2 class="h6 fw-bold mb-0">Materiales gestionados ({{ $operacion->materiales->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Material</th>
                        <th>Cantidad (kg)</th>
                        <th>Precio unitario</th>
                        <th class="text-end pe-4">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operacion->materiales as $mat)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $mat->nombre }}</td>
                            <td>{{ number_format($mat->pivot->cantidad_kg, 2) }} kg</td>
                            <td>L {{ number_format($mat->pivot->precio_unitario, 2) }}</td>
                            <td class="text-end pe-4 fw-bold text-success">L {{ number_format($mat->pivot->subtotal, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">No hay materiales individuales
                                registrados en esta operación.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom p-3">
            <h2 class="h6 fw-bold mb-0">Historial de pagos ({{ $operacion->pagos->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Fecha de pago</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th class="text-end pe-4">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operacion->pagos as $pago)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="small">{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                            <td class="small">{{ $pago->metodo_pago }}</td>
                            <td class="small text-secondary">{{ $pago->referencia ?? '—' }}</td>
                            <td class="text-end pe-4 fw-bold text-success">L {{ number_format($pago->monto, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">Todavía no se han registrado pagos
                                para esta operación.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
