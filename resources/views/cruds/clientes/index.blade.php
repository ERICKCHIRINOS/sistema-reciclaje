@extends('layouts.app')

@section('titulo', 'Clientes - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Clientes</h1>
            <p class="text-secondary small mb-0">
                Mostrando <strong>{{ $clientes_count }}</strong> registros ·
                Clientes con operaciones: <strong class="text-success">{{ $clientes_where_has_count }}</strong>
            </p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearCliente">
            + Nuevo Cliente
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
            <form action="{{ route('clientes.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Buscar por nombre, identidad o empresa</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                        placeholder="Ej. Sofía, 0801..., Comercial Verde...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tipo de cliente</label>
                    <select name="tipo_cliente" class="form-select">
                        <option value="">Todos</option>
                        <option value="Persona" {{ request('tipo_cliente') == 'Persona' ? 'selected' : '' }}>Persona
                        </option>
                        <option value="Empresa" {{ request('tipo_cliente') == 'Empresa' ? 'selected' : '' }}>Empresa
                        </option>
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
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="con_operaciones" value="1"
                            id="filtroConOperaciones" {{ request()->boolean('con_operaciones') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="filtroConOperaciones">Solo clientes con
                            operaciones</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2 justify-content-end">
                    <a href="{{ route('clientes.index') }}"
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
                        <th>Cliente</th>
                        <th>Tipo / Empresa</th>
                        <th>Contacto</th>
                        <th class="text-center">Operaciones</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $cliente->nombre }}</div>
                                <div class="text-secondary small">{{ $cliente->identidad ?? 'Sin identidad' }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-light border text-dark">{{ $cliente->tipo_cliente }}</span>
                                @if ($cliente->nombre_empresa)
                                    <div class="small text-secondary mt-1">{{ $cliente->nombre_empresa }}</div>
                                @endif
                            </td>
                            <td class="small">
                                <div>{{ $cliente->telefono }}</div>
                                <div class="text-secondary">{{ $cliente->correo_electronico }}</div>
                            </td>
                            <td class="text-center">
                                <span
                                    class="badge text-bg-success rounded-pill px-3">{{ $cliente->operaciones_count }}</span>
                            </td>
                            <td>
                                @if ($cliente->estado)
                                    <span class="badge text-bg-success rounded-pill">Activo</span>
                                @else
                                    <span class="badge text-bg-secondary rounded-pill">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('clientes.show', $cliente) }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3">Historial</a>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarCliente{{ $cliente->id }}">Editar</button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarCliente{{ $cliente->id }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No se encontraron clientes con esos
                                filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($clientes as $cliente)
        <x-modal-crud id="modalEditarCliente{{ $cliente->id }}" titulo="Editar Cliente" tamano="modal-lg">
            <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $cliente->nombre }}"
                            required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Tipo</label>
                        <select name="tipo_cliente" class="form-select" required>
                            <option value="Persona" {{ $cliente->tipo_cliente == 'Persona' ? 'selected' : '' }}>Persona
                            </option>
                            <option value="Empresa" {{ $cliente->tipo_cliente == 'Empresa' ? 'selected' : '' }}>Empresa
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="1" {{ $cliente->estado ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$cliente->estado ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Identidad / RTN (opcional)</label>
                        <input type="text" name="identidad" class="form-control" value="{{ $cliente->identidad }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nombre de empresa (si aplica)</label>
                        <input type="text" name="nombre_empresa" class="form-control"
                            value="{{ $cliente->nombre_empresa }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="{{ $cliente->telefono }}"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Correo electrónico</label>
                        <input type="email" name="correo_electronico" class="form-control"
                            value="{{ $cliente->correo_electronico }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="2" required>{{ $cliente->direccion }}</textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                </div>
            </form>
        </x-modal-crud>

        <x-modal-crud id="modalEliminarCliente{{ $cliente->id }}" titulo="Eliminar Cliente" tamano="modal-sm">
            <p class="text-secondary small">¿Estás seguro de eliminar a <strong>{{ $cliente->nombre }}</strong>?</p>
            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST"
                class="d-flex justify-content-end gap-2 mt-3">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
            </form>
        </x-modal-crud>
    @endforeach

    <x-modal-crud id="modalCrearCliente" titulo="Registrar Cliente" tamano="modal-lg">
        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Tipo</label>
                    <select name="tipo_cliente" class="form-select" required>
                        <option value="Persona" {{ old('tipo_cliente') == 'Persona' ? 'selected' : '' }}>Persona</option>
                        <option value="Empresa" {{ old('tipo_cliente') == 'Empresa' ? 'selected' : '' }}>Empresa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="1" selected>Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Identidad / RTN (opcional)</label>
                    <input type="text" name="identidad" class="form-control" value="{{ old('identidad') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nombre de empresa (si es Empresa)</label>
                    <input type="text" name="nombre_empresa" class="form-control"
                        value="{{ old('nombre_empresa') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Correo electrónico</label>
                    <input type="email" name="correo_electronico" class="form-control"
                        value="{{ old('correo_electronico') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Dirección</label>
                    <textarea name="direccion" class="form-control" rows="2" required>{{ old('direccion') }}</textarea>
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
