@extends('layouts.app')

@php
    $es_cliente = auth()->user()->esCliente();
    $metodos_pago = ['Efectivo', 'Transferencia bancaria', 'Depósito bancario', 'Pago con tarjeta'];
@endphp

@section('titulo', ($es_cliente ? 'Mis Pagos' : 'Gestión de Pagos') . ' - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $es_cliente ? 'Mis Pagos' : 'Gestión de Pagos' }}</h1>
            <p class="text-secondary small mb-0">
                Mostrando <strong>{{ $pagos_count }}</strong> pagos ·
                Total recaudado en vista: <strong class="text-success">L {{ number_format($pagos_sum, 2) }}</strong>
            </p>
        </div>
        @if (!$es_cliente)
            <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
                data-bs-target="#modalCrearPago">
                + Registrar Pago
            </button>
        @endif
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <strong>Revisa los datos ingresados:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="{{ route('pagos.index') }}" method="GET" class="row g-3 align-items-end">
                @if (!$es_cliente)
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Operación</label>
                        <select name="operacion_id" class="form-select">
                            <option value="">Todas las operaciones</option>
                            @foreach ($operaciones_activas as $op)
                                <option value="{{ $op->id }}"
                                    {{ request('operacion_id') == $op->id ? 'selected' : '' }}>
                                    {{ $op->numero_operacion }} - {{ $op->cliente->nombre ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Fecha exacta</label>
                    <input type="date" name="fecha_exacta" value="{{ request('fecha_exacta') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Desde</label>
                    <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Hasta</label>
                    <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="form-control">
                </div>
                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="{{ route('pagos.index') }}"
                        class="btn btn-outline-secondary btn-sm rounded-pill px-3">Limpiar</a>
                    <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Operación / Cliente</th>
                        <th>Fecha pago</th>
                        <th>Método / Referencia</th>
                        <th>Monto</th>
                        <th>Estado operación</th>
                        @if (!$es_cliente)
                            <th class="text-end pe-4">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        @php $saldo_op = $pago->operacion ? $pago->operacion->saldoPendiente() : 0; @endphp
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="small">
                                <div class="fw-bold">{{ $pago->operacion->numero_operacion ?? '—' }}</div>
                                <div class="text-secondary">{{ $pago->operacion->cliente->nombre ?? '—' }}</div>
                            </td>
                            <td class="small">{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                            <td class="small">
                                <div class="fw-semibold">{{ $pago->metodo_pago }}</div>
                                <div class="text-secondary">{{ $pago->referencia ?? 'Sin referencia' }}</div>
                            </td>
                            <td class="fw-bold text-success">L {{ number_format($pago->monto, 2) }}</td>
                            <td class="small">
                                @if ($saldo_op <= 0)
                                    <span class="badge text-bg-success rounded-pill">Completamente pagada</span>
                                @else
                                    <span class="badge text-bg-warning rounded-pill">Saldo: L
                                        {{ number_format($saldo_op, 2) }}</span>
                                @endif
                            </td>
                            @if (!$es_cliente)
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarPago{{ $pago->id }}">Editar</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarPago{{ $pago->id }}">Eliminar</button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $es_cliente ? 6 : 7 }}" class="text-center text-secondary py-4">No se
                                encontraron pagos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (!$es_cliente)
        @foreach ($pagos as $pago)
            <x-modal-crud id="modalEditarPago{{ $pago->id }}" titulo="Editar Pago" tamano="modal-lg">
                <form action="{{ route('pagos.update', $pago) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Fecha de pago</label>
                            <input type="date" name="fecha_pago" class="form-control"
                                value="{{ $pago->fecha_pago->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Monto (L)</label>
                            <input type="number" step="0.01" min="0.01" name="monto" class="form-control"
                                value="{{ $pago->monto }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Método de pago</label>
                            <select name="metodo_pago" class="form-select" required>
                                @foreach ($metodos_pago as $metodo)
                                    <option value="{{ $metodo }}"
                                        {{ $pago->metodo_pago == $metodo ? 'selected' : '' }}>{{ $metodo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Referencia (opcional)</label>
                            <input type="text" name="referencia" class="form-control"
                                value="{{ $pago->referencia }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Observación (opcional)</label>
                            <textarea name="observacion" class="form-control" rows="2">{{ $pago->observacion }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                    </div>
                </form>
            </x-modal-crud>

            <x-modal-crud id="modalEliminarPago{{ $pago->id }}" titulo="Eliminar Pago" tamano="modal-sm">
                <p class="text-secondary small">¿Estás seguro de eliminar este pago de <strong>L
                        {{ number_format($pago->monto, 2) }}</strong>?</p>
                <form action="{{ route('pagos.destroy', $pago) }}" method="POST"
                    class="d-flex justify-content-end gap-2 mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
                </form>
            </x-modal-crud>
        @endforeach

        <x-modal-crud id="modalCrearPago" titulo="Registrar Nuevo Pago" tamano="modal-lg">
            <form action="{{ route('pagos.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Operación (muestra saldo pendiente)</label>
                        <select name="operacion_id" class="form-select" required>
                            <option value="" disabled selected>Selecciona una operación...</option>
                            @foreach ($operaciones_activas as $op)
                                @php $saldo_op = $op->saldoPendiente(); @endphp
                                @if ($saldo_op > 0)
                                    <option value="{{ $op->id }}"
                                        {{ old('operacion_id') == $op->id ? 'selected' : '' }}>
                                        {{ $op->numero_operacion }} · {{ $op->cliente->nombre ?? '' }} — Saldo pendiente:
                                        L {{ number_format($saldo_op, 2) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Fecha de pago</label>
                        <input type="date" name="fecha_pago" class="form-control"
                            value="{{ old('fecha_pago', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Monto (L)</label>
                        <input type="number" step="0.01" min="0.01" name="monto" class="form-control"
                            value="{{ old('monto') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Método de pago</label>
                        <select name="metodo_pago" class="form-select" required>
                            @foreach ($metodos_pago as $metodo)
                                <option value="{{ $metodo }}"
                                    {{ old('metodo_pago') == $metodo ? 'selected' : '' }}>{{ $metodo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Referencia (opcional)</label>
                        <input type="text" name="referencia" class="form-control" value="{{ old('referencia') }}"
                            placeholder="N.º de transferencia o boleta">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Observación (opcional)</label>
                        <textarea name="observacion" class="form-control" rows="2">{{ old('observacion') }}</textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Guardar Pago</button>
                </div>
            </form>
        </x-modal-crud>
    @endif
@endsection
