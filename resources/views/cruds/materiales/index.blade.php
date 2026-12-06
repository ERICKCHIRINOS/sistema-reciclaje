@extends('layouts.app')

@section('titulo', 'Materiales Reciclables - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Materiales Reciclables</h1>
            <p class="text-secondary small mb-0">
                Mostrando <strong>{{ $materiales_count }}</strong> registros ·
                Activos: <strong class="text-success">{{ $materiales_activos_count }}</strong>
            </p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearMaterial">
            + Nuevo Material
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
            <form action="{{ route('materiales.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Buscar por nombre</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                        placeholder="Ej. Botellas PET, Cartón...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Categoría</label>
                    <select name="categoria" class="form-select">
                        <option value="">Todas</option>
                        @foreach (['Plástico', 'Papel y cartón', 'Metales', 'Vidrio'] as $cat)
                            <option value="{{ $cat }}" {{ request('categoria') == $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Ordenar precio</label>
                    <select name="orden_precio" class="form-select">
                        <option value="desc" {{ request('orden_precio', 'desc') == 'desc' ? 'selected' : '' }}>Mayor a
                            menor</option>
                        <option value="asc" {{ request('orden_precio') == 'asc' ? 'selected' : '' }}>Menor a mayor
                        </option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="{{ route('materiales.index') }}"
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
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Unidad</th>
                        <th>Precio ref.</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materiales as $material)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $material->nombre }}</div>
                                <div class="text-secondary small">{{ Str::limit($material->descripcion, 60) }}</div>
                            </td>
                            <td><span class="badge text-bg-light border text-dark">{{ $material->categoria }}</span></td>
                            <td class="text-capitalize">{{ $material->unidad_medida }}</td>
                            <td class="fw-bold text-success">L {{ number_format($material->precio_referencia, 2) }}</td>
                            <td>
                                @if ($material->estado)
                                    <span class="badge text-bg-success rounded-pill">Activo</span>
                                @else
                                    <span class="badge text-bg-secondary rounded-pill">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarMaterial{{ $material->id }}">Editar</button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarMaterial{{ $material->id }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No se encontraron materiales con esos
                                filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($materiales as $material)
        <x-modal-crud id="modalEditarMaterial{{ $material->id }}" titulo="Editar Material" tamano="modal-lg">
            <form action="{{ route('materiales.update', $material) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $material->nombre }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Categoría</label>
                        <select name="categoria" class="form-select" required>
                            @foreach (['Plástico', 'Papel y cartón', 'Metales', 'Vidrio'] as $cat)
                                <option value="{{ $cat }}" {{ $material->categoria == $cat ? 'selected' : '' }}>
                                    {{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Unidad de medida</label>
                        <select name="unidad_medida" class="form-select" required>
                            @foreach (['kilogramo', 'unidad', 'tonelada'] as $unidad)
                                <option value="{{ $unidad }}"
                                    {{ $material->unidad_medida == $unidad ? 'selected' : '' }}>{{ ucfirst($unidad) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Precio referencia (L)</label>
                        <input type="number" step="0.01" min="0.01" name="precio_referencia"
                            class="form-control" value="{{ $material->precio_referencia }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="1" {{ $material->estado ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$material->estado ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" required>{{ $material->descripcion }}</textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                </div>
            </form>
        </x-modal-crud>

        <x-modal-crud id="modalEliminarMaterial{{ $material->id }}" titulo="Eliminar Material" tamano="modal-sm">
            <p class="text-secondary small">¿Estás seguro de eliminar <strong>{{ $material->nombre }}</strong>?</p>
            <form action="{{ route('materiales.destroy', $material) }}" method="POST"
                class="d-flex justify-content-end gap-2 mt-3">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
            </form>
        </x-modal-crud>
    @endforeach

    <x-modal-crud id="modalCrearMaterial" titulo="Registrar Material Reciclable" tamano="modal-lg">
        <form action="{{ route('materiales.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <option value="" disabled selected>Selecciona una categoría...</option>
                        @foreach (['Plástico', 'Papel y cartón', 'Metales', 'Vidrio'] as $cat)
                            <option value="{{ $cat }}" {{ old('categoria') == $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Unidad de medida</label>
                    <select name="unidad_medida" class="form-select" required>
                        <option value="kilogramo" selected>Kilogramo</option>
                        <option value="unidad">Unidad</option>
                        <option value="tonelada">Tonelada</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Precio referencia (L)</label>
                    <input type="number" step="0.01" min="0.01" name="precio_referencia" class="form-control"
                        value="{{ old('precio_referencia') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="1" selected>Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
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
