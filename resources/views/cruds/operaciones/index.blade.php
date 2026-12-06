@extends('layouts.app')

@php
    $es_cliente = auth()->user()->esCliente();
    $estados_lista = ['Pendiente', 'Programada', 'En proceso', 'Finalizada', 'Cancelada'];
    $tipos_lista = ['Recolección', 'Clasificación', 'Transporte', 'Procesamiento', 'Gestión integral'];
@endphp

@section('titulo', ($es_cliente ? 'Mis Recolecciones' : 'Operaciones de Reciclaje') . ' - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                {{ $es_cliente ? 'Mis Recolecciones y Pedidos' : 'Gestión de Operaciones de Reciclaje' }}</h1>
            <p class="text-secondary small mb-0">
                Mostrando <strong>{{ $operaciones_count }}</strong> registros
                @if (!$es_cliente)
                    · Activas (sin canceladas): <strong class="text-success">{{ $operaciones_not_in_count }}</strong>
                @endif
            </p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearOperacion">
            {{ $es_cliente ? '+ Solicitar Recolección' : '+ Nueva Operación' }}
        </button>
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
            <form action="{{ route('operaciones.index') }}" method="GET" class="row g-3 align-items-end">
                @if (!$es_cliente)
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Cliente</label>
                        <select name="cliente_id" class="form-select">
                            <option value="">Todos los clientes</option>
                            @foreach ($clientes_disponibles as $cli)
                                <option value="{{ $cli->id }}"
                                    {{ request('cliente_id') == $cli->id ? 'selected' : '' }}>{{ $cli->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Fecha exacta (solicitud)</label>
                    <input type="date" name="fecha_exacta" value="{{ request('fecha_exacta') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Desde</label>
                    <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Hasta</label>
                    <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-semibold d-block">Filtrar por estados</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($estados_lista as $est)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="estados[]"
                                    value="{{ $est }}" id="filtro_est_{{ $loop->index }}"
                                    {{ in_array($est, request('estados', [])) ? 'checked' : '' }}>
                                <label class="form-check-label small"
                                    for="filtro_est_{{ $loop->index }}">{{ $est }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="excluir_canceladas" value="1"
                            id="filtroExcluirCanceladas" {{ request()->boolean('excluir_canceladas') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="filtroExcluirCanceladas">Excluir operaciones
                            canceladas</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="{{ route('operaciones.index') }}"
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
                        <th>N.º Operación</th>
                        @if (!$es_cliente)
                            <th>Cliente</th>
                        @endif
                        <th>Fechas</th>
                        <th>Tipo / Paquete</th>
                        <th>Presupuesto / Saldo</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operaciones as $operacion)
                        @php
                            $pagado = $operacion->pagos->sum('monto');
                            $saldo = max(0, $operacion->presupuesto_total - $pagado);
                            $puede_editar = !$es_cliente || $operacion->estado === 'Pendiente';
                            $badge = match ($operacion->estado) {
                                'Pendiente' => 'text-bg-warning',
                                'Programada' => 'text-bg-info',
                                'En proceso' => 'text-bg-primary',
                                'Finalizada' => 'text-bg-success',
                                default => 'text-bg-danger',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $operacion->numero_operacion }}</div>
                                <div class="text-secondary small">{{ $operacion->materiales->count() }} material(es)</div>
                            </td>
                            @if (!$es_cliente)
                                <td class="small">
                                    <div class="fw-semibold">{{ $operacion->cliente->nombre ?? '—' }}</div>
                                    <div class="text-secondary">{{ $operacion->empleado->nombre ?? 'Sin asignar' }}</div>
                                </td>
                            @endif
                            <td class="small">
                                <div>Sol: {{ $operacion->fecha_solicitud->format('d/m/Y') }}</div>
                                <div class="text-secondary">Rec:
                                    {{ $operacion->fecha_recoleccion ? $operacion->fecha_recoleccion->format('d/m/Y') : 'Por definir' }}
                                </div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $operacion->tipo_operacion }}</div>
                                <div class="text-secondary">{{ $operacion->paquete->nombre ?? 'Sin paquete' }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-bold">L {{ number_format($operacion->presupuesto_total, 2) }}</div>
                                @if ($operacion->estado !== 'Cancelada')
                                    <div class="{{ $saldo > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $saldo > 0 ? 'Saldo: L ' . number_format($saldo, 2) : 'Pagada' }}
                                    </div>
                                @endif
                            </td>
                            <td><span class="badge {{ $badge }} rounded-pill">{{ $operacion->estado }}</span></td>
                            <td class="text-end pe-4">
                                <a href="{{ route('operaciones.show', $operacion) }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3">Ver</a>
                                @if ($puede_editar)
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarOperacion{{ $operacion->id }}">Editar</button>
                                @endif
                                @if (!$es_cliente)
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarOperacion{{ $operacion->id }}">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $es_cliente ? 7 : 8 }}" class="text-center text-secondary py-4">No se
                                encontraron operaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($operaciones as $operacion)
        @php $puede_editar = !$es_cliente || $operacion->estado === 'Pendiente'; @endphp

        @if ($puede_editar)
            <x-modal-crud id="modalEditarOperacion{{ $operacion->id }}"
                titulo="Editar Operación {{ $operacion->numero_operacion }}" tamano="modal-lg">
                <form action="{{ route('operaciones.update', $operacion) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tipo de operación</label>
                            <select name="tipo_operacion" class="form-select" required>
                                @foreach ($tipos_lista as $tipo)
                                    <option value="{{ $tipo }}"
                                        {{ $operacion->tipo_operacion == $tipo ? 'selected' : '' }}>{{ $tipo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Paquete comercial (opcional)</label>
                            <select name="paquete_id" class="form-select">
                                <option value="">Sin paquete</option>
                                @foreach ($paquetes_disponibles as $paq)
                                    <option value="{{ $paq->id }}"
                                        {{ $operacion->paquete_id == $paq->id ? 'selected' : '' }}>
                                        {{ $paq->nombre }} (L {{ number_format($paq->precio, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Fecha de recolección</label>
                            <input type="date" name="fecha_recoleccion" class="form-control"
                                value="{{ $operacion->fecha_recoleccion ? $operacion->fecha_recoleccion->format('Y-m-d') : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Estado</label>
                            <select name="estado" class="form-select" required>
                                @if ($es_cliente)
                                    <option value="Pendiente" {{ $operacion->estado == 'Pendiente' ? 'selected' : '' }}>
                                        Pendiente</option>
                                    <option value="Cancelada" {{ $operacion->estado == 'Cancelada' ? 'selected' : '' }}>
                                        Cancelar solicitud</option>
                                @else
                                    @foreach ($estados_lista as $est)
                                        <option value="{{ $est }}"
                                            {{ $operacion->estado == $est ? 'selected' : '' }}>{{ $est }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Ubicación de recolección</label>
                            <input type="text" name="ubicacion" class="form-control"
                                value="{{ $operacion->ubicacion }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2" required>{{ $operacion->descripcion }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Observaciones (opcional)</label>
                            <textarea name="observaciones" class="form-control" rows="2">{{ $operacion->observaciones }}</textarea>
                        </div>
                        @if (!$es_cliente)
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-semibold small mb-0">Materiales gestionados (kg)</label>
                                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill"
                                        onclick="agregarFilaMaterial('contenedorMatEditar{{ $operacion->id }}')">+ Agregar
                                        material</button>
                                </div>
                                <div id="contenedorMatEditar{{ $operacion->id }}" class="d-grid gap-2">
                                    @foreach ($operacion->materiales as $index => $mat_op)
                                        <div class="row g-2 align-items-center fila-material">
                                            <div class="col-md-7">
                                                <select name="materiales[{{ $index }}][material_id]"
                                                    class="form-select form-select-sm" required>
                                                    @foreach ($materiales_disponibles as $mat)
                                                        <option value="{{ $mat->id }}"
                                                            {{ $mat_op->id == $mat->id ? 'selected' : '' }}>
                                                            {{ $mat->nombre }} (L
                                                            {{ number_format($mat->precio_referencia, 2) }}/kg)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" step="0.01" min="0.1"
                                                    name="materiales[{{ $index }}][cantidad_kg]"
                                                    value="{{ $mat_op->pivot->cantidad_kg }}"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                                    onclick="this.closest('.fila-material').remove()">Quitar</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                    </div>
                </form>
            </x-modal-crud>
        @endif

        @if (!$es_cliente)
            <x-modal-crud id="modalEliminarOperacion{{ $operacion->id }}" titulo="Eliminar Operación" tamano="modal-sm">
                <p class="text-secondary small">¿Estás seguro de eliminar la operación
                    <strong>{{ $operacion->numero_operacion }}</strong>?</p>
                <form action="{{ route('operaciones.destroy', $operacion) }}" method="POST"
                    class="d-flex justify-content-end gap-2 mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
                </form>
            </x-modal-crud>
        @endif
    @endforeach

    <x-modal-crud id="modalCrearOperacion"
        titulo="{{ $es_cliente ? 'Solicitar Recolección' : 'Registrar Nueva Operación' }}" tamano="modal-lg">
        <form action="{{ route('operaciones.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                @if (!$es_cliente)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Cliente</label>
                        <select name="cliente_id" class="form-select" required>
                            <option value="" disabled selected>Selecciona un cliente...</option>
                            @foreach ($clientes_disponibles as $cli)
                                <option value="{{ $cli->id }}"
                                    {{ old('cliente_id') == $cli->id ? 'selected' : '' }}>
                                    {{ $cli->nombre }} {{ $cli->nombre_empresa ? '(' . $cli->nombre_empresa . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Fecha solicitud</label>
                        <input type="date" name="fecha_solicitud" class="form-control"
                            value="{{ old('fecha_solicitud', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            @foreach ($estados_lista as $est)
                                <option value="{{ $est }}"
                                    {{ old('estado', 'Pendiente') == $est ? 'selected' : '' }}>{{ $est }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Tipo de operación</label>
                    <select name="tipo_operacion" class="form-select" required>
                        @foreach ($tipos_lista as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo_operacion') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Paquete comercial (opcional)</label>
                    <select name="paquete_id" class="form-select">
                        <option value="">Sin paquete</option>
                        @foreach ($paquetes_disponibles as $paq)
                            <option value="{{ $paq->id }}" {{ old('paquete_id') == $paq->id ? 'selected' : '' }}>
                                {{ $paq->nombre }} (L {{ number_format($paq->precio, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Fecha recolección (opcional)</label>
                    <input type="date" name="fecha_recoleccion" class="form-control"
                        value="{{ old('fecha_recoleccion') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Ubicación de recolección</label>
                    <input type="text" name="ubicacion" class="form-control"
                        value="{{ old('ubicacion', $es_cliente ? optional(auth()->user()->cliente)->direccion : '') }}"
                        required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2" required>{{ old('descripcion') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Observaciones (opcional)</label>
                    <textarea name="observaciones" class="form-control" rows="2">{{ old('observaciones') }}</textarea>
                </div>
                @if (!$es_cliente)
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold small mb-0">Materiales reciclables (kg)</label>
                            <button type="button" class="btn btn-outline-success btn-sm rounded-pill"
                                onclick="agregarFilaMaterial('contenedorMatCrear')">+ Agregar material</button>
                        </div>
                        <div id="contenedorMatCrear" class="d-grid gap-2"></div>
                        <div class="form-text">Puedes elegir un paquete, agregar materiales individuales o combinar ambos.
                        </div>
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success rounded-pill px-4">Guardar</button>
            </div>
        </form>
    </x-modal-crud>

    @if (!$es_cliente)
        <template id="plantillaFilaMaterial">
            <div class="row g-2 align-items-center fila-material">
                <div class="col-md-7">
                    <select name="materiales[__INDEX__][material_id]" class="form-select form-select-sm" required>
                        <option value="" disabled selected>Selecciona un material...</option>
                        @foreach ($materiales_disponibles as $mat)
                            <option value="{{ $mat->id }}">{{ $mat->nombre }} (L
                                {{ number_format($mat->precio_referencia, 2) }}/kg)</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0.1" name="materiales[__INDEX__][cantidad_kg]"
                        class="form-control form-control-sm" placeholder="Cantidad kg" required>
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100"
                        onclick="this.closest('.fila-material').remove()">Quitar</button>
                </div>
            </div>
        </template>
    @endif
@endsection

@push('scripts')
    <script>
        function agregarFilaMaterial(contenedorId) {
            const plantilla = document.getElementById('plantillaFilaMaterial');
            const contenedor = document.getElementById(contenedorId);
            if (!plantilla || !contenedor) return;
            const indice = Date.now() + Math.floor(Math.random() * 1000);
            contenedor.insertAdjacentHTML('beforeend', plantilla.innerHTML.replaceAll('__INDEX__', indice));
        }
    </script>
@endpush
