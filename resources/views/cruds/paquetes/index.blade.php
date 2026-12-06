@extends('layouts.app')

@section('titulo', 'Paquetes Comerciales - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Paquetes Comerciales</h1>
            <p class="text-secondary small mb-0">Mostrando <strong>{{ $paquetes_count }}</strong> paquetes registrados</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearPaquete">
            + Nuevo Paquete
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
            <form action="{{ route('paquetes.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Buscar por nombre</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                        placeholder="Ej. Reciclaje residencial, Gestión integral...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activos</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2 justify-content-end">
                    <a href="{{ route('paquetes.index') }}"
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
                        <th>Paquete</th>
                        <th>Precio</th>
                        <th>Duración</th>
                        <th>Materiales incluidos</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paquetes as $paquete)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $paquete->nombre }}</div>
                                <div class="text-secondary small">{{ Str::limit($paquete->descripcion, 60) }}</div>
                            </td>
                            <td class="fw-bold text-success">L {{ number_format($paquete->precio, 2) }}</td>
                            <td class="small">{{ $paquete->duracion }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($paquete->materiales as $mat)
                                        <span class="badge text-bg-light border text-dark">{{ $mat->nombre }}</span>
                                    @empty
                                        <span class="text-secondary small">Sin materiales</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                @if ($paquete->estado)
                                    <span class="badge text-bg-success rounded-pill">Activo</span>
                                @else
                                    <span class="badge text-bg-secondary rounded-pill">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarPaquete{{ $paquete->id }}">Editar</button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarPaquete{{ $paquete->id }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No se encontraron paquetes
                                comerciales con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($paquetes as $paquete)
        @php $materiales_ids = $paquete->materiales->pluck('id')->toArray(); @endphp

        <x-modal-crud id="modalEditarPaquete{{ $paquete->id }}" titulo="Editar Paquete Comercial" tamano="modal-lg">
            <form action="{{ route('paquetes.update', $paquete) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nombre del paquete</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $paquete->nombre }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Precio (L)</label>
                        <input type="number" step="0.01" min="0.01" name="precio" class="form-control"
                            value="{{ $paquete->precio }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Duración</label>
                        <input type="text" name="duracion" class="form-control" value="{{ $paquete->duracion }}"
                            required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2" required>{{ $paquete->descripcion }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="1" {{ $paquete->estado ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$paquete->estado ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small d-block">Materiales incluidos (selecciona al menos
                            uno)</label>
                        <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                            <div class="row g-2">
                                @foreach ($materiales_disponibles as $mat)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="materiales[]"
                                                value="{{ $mat->id }}"
                                                id="edit_paq_{{ $paquete->id }}_mat_{{ $mat->id }}"
                                                {{ in_array($mat->id, $materiales_ids) ? 'checked' : '' }}>
                                            <label class="form-check-label small"
                                                for="edit_paq_{{ $paquete->id }}_mat_{{ $mat->id }}">
                                                {{ $mat->nombre }} <span
                                                    class="text-secondary">({{ $mat->categoria }})</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                </div>
            </form>
        </x-modal-crud>

        <x-modal-crud id="modalEliminarPaquete{{ $paquete->id }}" titulo="Eliminar Paquete" tamano="modal-sm">
            <p class="text-secondary small">¿Estás seguro de eliminar el paquete <strong>{{ $paquete->nombre }}</strong>?
            </p>
            <form action="{{ route('paquetes.destroy', $paquete) }}" method="POST"
                class="d-flex justify-content-end gap-2 mt-3">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
            </form>
        </x-modal-crud>
    @endforeach

    <x-modal-crud id="modalCrearPaquete" titulo="Registrar Paquete Comercial" tamano="modal-lg">
        <form action="{{ route('paquetes.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nombre del paquete</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Precio (L)</label>
                    <input type="number" step="0.01" min="0.01" name="precio" class="form-control"
                        value="{{ old('precio') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Duración</label>
                    <input type="text" name="duracion" class="form-control" value="{{ old('duracion') }}"
                        placeholder="Ej. Mensual" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2" required>{{ old('descripcion') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="1" selected>Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small d-block">Materiales incluidos (selecciona al menos
                        uno)</label>
                    <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                        <div class="row g-2">
                            @forelse ($materiales_disponibles as $mat)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="materiales[]"
                                            value="{{ $mat->id }}" id="crear_mat_{{ $mat->id }}"
                                            {{ in_array($mat->id, old('materiales', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="crear_mat_{{ $mat->id }}">
                                            {{ $mat->nombre }} <span
                                                class="text-secondary">({{ $mat->categoria }})</span>
                                        </label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-secondary small">No hay materiales activos disponibles.</div>
                            @endforelse
                        </div>
                    </div>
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
