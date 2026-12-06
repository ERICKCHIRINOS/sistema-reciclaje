@extends('layouts.app')

@section('titulo', 'Equipos y Maquinaria - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Equipos y Maquinaria</h1>
            <p class="text-secondary small mb-0">
                Mostrando <strong>{{ $equipos_count }}</strong> registros ·
                Disponibles: <strong class="text-success">{{ $equipos_disponibles_count }}</strong> ·
                Fuera de servicio: <strong class="text-danger">{{ $equipos_fuera_servicio_count }}</strong>
            </p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearEquipo">
            + Nuevo Equipo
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
            <form action="{{ route('equipos.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Buscar por nombre o código</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                        placeholder="Ej. Prensa, EQ-0001...">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Categoría</label>
                    <select name="categoria" class="form-select">
                        <option value="">Todas</option>
                        @foreach (['Transporte', 'Almacenamiento', 'Compactación', 'Procesamiento', 'Clasificación', 'Pesaje'] as $cat)
                            <option value="{{ $cat }}" {{ request('categoria') == $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach (['Activo', 'En mantenimiento', 'Fuera de servicio'] as $est)
                            <option value="{{ $est }}" {{ request('estado') == $est ? 'selected' : '' }}>
                                {{ $est }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="{{ route('equipos.index') }}"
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
                        <th>Código</th>
                        <th>Equipo</th>
                        <th>Categoría</th>
                        <th>Disponibilidad</th>
                        <th>Adquisición</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipos as $equipo)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-secondary">{{ $equipo->codigo }}</td>
                            <td>
                                <div class="fw-semibold">{{ $equipo->nombre }}</div>
                                <div class="text-secondary small">{{ Str::limit($equipo->descripcion, 55) }}</div>
                            </td>
                            <td><span class="badge text-bg-light border text-dark">{{ $equipo->categoria }}</span></td>
                            <td>
                                <span class="fw-bold">{{ $equipo->cantidad_disponible }}</span>
                                <span class="text-secondary small">/ {{ $equipo->cantidad_total }}</span>
                            </td>
                            <td class="small text-secondary">
                                {{ $equipo->fecha_adquisicion ? $equipo->fecha_adquisicion->format('d/m/Y') : '—' }}</td>
                            <td>
                                @if ($equipo->estado === 'Activo')
                                    <span class="badge text-bg-success rounded-pill">Activo</span>
                                @elseif ($equipo->estado === 'En mantenimiento')
                                    <span class="badge text-bg-warning rounded-pill">En mantenimiento</span>
                                @else
                                    <span class="badge text-bg-danger rounded-pill">Fuera de servicio</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarEquipo{{ $equipo->id }}">Editar</button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarEquipo{{ $equipo->id }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">No se encontraron equipos con esos
                                filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($equipos as $equipo)
        <x-modal-crud id="modalEditarEquipo{{ $equipo->id }}" titulo="Editar Equipo" tamano="modal-lg">
            <form action="{{ route('equipos.update', $equipo) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Código</label>
                        <input type="text" name="codigo" class="form-control" value="{{ $equipo->codigo }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $equipo->nombre }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Categoría</label>
                        <select name="categoria" class="form-select" required>
                            @foreach (['Transporte', 'Almacenamiento', 'Compactación', 'Procesamiento', 'Clasificación', 'Pesaje'] as $cat)
                                <option value="{{ $cat }}" {{ $equipo->categoria == $cat ? 'selected' : '' }}>
                                    {{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            @foreach (['Activo', 'En mantenimiento', 'Fuera de servicio'] as $est)
                                <option value="{{ $est }}" {{ $equipo->estado == $est ? 'selected' : '' }}>
                                    {{ $est }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Cantidad total</label>
                        <input type="number" min="1" name="cantidad_total" class="form-control"
                            value="{{ $equipo->cantidad_total }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Cantidad disponible</label>
                        <input type="number" min="0" name="cantidad_disponible" class="form-control"
                            value="{{ $equipo->cantidad_disponible }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Fecha adquisición</label>
                        <input type="date" name="fecha_adquisicion" class="form-control"
                            value="{{ $equipo->fecha_adquisicion ? $equipo->fecha_adquisicion->format('Y-m-d') : '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" required>{{ $equipo->descripcion }}</textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                </div>
            </form>
        </x-modal-crud>

        <x-modal-crud id="modalEliminarEquipo{{ $equipo->id }}" titulo="Eliminar Equipo" tamano="modal-sm">
            <p class="text-secondary small">¿Estás seguro de eliminar <strong>{{ $equipo->nombre }}</strong>
                ({{ $equipo->codigo }})?</p>
            <form action="{{ route('equipos.destroy', $equipo) }}" method="POST"
                class="d-flex justify-content-end gap-2 mt-3">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
            </form>
        </x-modal-crud>
    @endforeach

    <x-modal-crud id="modalCrearEquipo" titulo="Registrar Equipo o Maquinaria" tamano="modal-lg">
        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Código</label>
                    <input type="text" name="codigo" class="form-control" value="{{ old('codigo') }}"
                        placeholder="Ej. EQ-0010" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <option value="" disabled selected>Selecciona una categoría...</option>
                        @foreach (['Transporte', 'Almacenamiento', 'Compactación', 'Procesamiento', 'Clasificación', 'Pesaje'] as $cat)
                            <option value="{{ $cat }}" {{ old('categoria') == $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Activo" selected>Activo</option>
                        <option value="En mantenimiento">En mantenimiento</option>
                        <option value="Fuera de servicio">Fuera de servicio</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Cantidad total</label>
                    <input type="number" min="1" name="cantidad_total" class="form-control"
                        value="{{ old('cantidad_total', 1) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Cantidad disponible</label>
                    <input type="number" min="0" name="cantidad_disponible" class="form-control"
                        value="{{ old('cantidad_disponible', 1) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Fecha adquisición</label>
                    <input type="date" name="fecha_adquisicion" class="form-control"
                        value="{{ old('fecha_adquisicion') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" required>{{ old('descripcion') }}</textarea>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success rounded-pill px-4">Guardar</button>
            </div>
        </form>
    </x-modal-crud>
@endsection
