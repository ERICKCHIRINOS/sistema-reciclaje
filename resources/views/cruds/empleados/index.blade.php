@extends('layouts.app')

@section('titulo', 'Empleados - CicloDEC')

@section('contenido')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Empleados</h1>
            <p class="text-secondary small mb-0">Mostrando <strong>{{ $empleados_count }}</strong> empleados registrados ·
                Módulo exclusivo de Administrador</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalCrearEmpleado">
            + Nuevo Empleado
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
            <form action="{{ route('empleados.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Buscar por nombre, identidad o cargo</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control"
                        placeholder="Ej. Carlos, 0801..., Supervisor...">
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
                    <a href="{{ route('empleados.index') }}"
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
                        <th>Empleado</th>
                        <th>Cargo</th>
                        <th>Contacto / Acceso</th>
                        <th class="text-center">Operaciones</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($empleados as $empleado)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $empleado->nombre }}</div>
                                <div class="text-secondary small">{{ $empleado->identidad ?? 'Sin identidad' }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-light border text-dark">{{ $empleado->cargo }}</span>
                                @if ($empleado->fecha_contratacion)
                                    <div class="text-secondary small mt-1">Desde
                                        {{ $empleado->fecha_contratacion->format('d/m/Y') }}</div>
                                @endif
                            </td>
                            <td class="small">
                                <div>{{ $empleado->telefono }}</div>
                                <div class="text-secondary">{{ $empleado->user->email ?? 'Sin usuario' }}</div>
                            </td>
                            <td class="text-center">
                                <span
                                    class="badge text-bg-success rounded-pill px-3">{{ $empleado->operaciones_count }}</span>
                            </td>
                            <td>
                                @if ($empleado->estado)
                                    <span class="badge text-bg-success rounded-pill">Activo</span>
                                @else
                                    <span class="badge text-bg-secondary rounded-pill">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('empleados.show', $empleado) }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3">Ver</a>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarEmpleado{{ $empleado->id }}">Editar</button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarEmpleado{{ $empleado->id }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No se encontraron empleados con esos
                                filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($empleados as $empleado)
        <x-modal-crud id="modalEditarEmpleado{{ $empleado->id }}" titulo="Editar Empleado" tamano="modal-lg">
            <form action="{{ route('empleados.update', $empleado) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $empleado->nombre }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Correo de acceso</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ $empleado->user->email ?? '' }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Identidad (opcional)</label>
                        <input type="text" name="identidad" class="form-control" value="{{ $empleado->identidad }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="{{ $empleado->telefono }}"
                            required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="1" {{ $empleado->estado ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$empleado->estado ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Cargo</label>
                        <input type="text" name="cargo" class="form-control" value="{{ $empleado->cargo }}"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Fecha de contratación</label>
                        <input type="date" name="fecha_contratacion" class="form-control"
                            value="{{ $empleado->fecha_contratacion ? $empleado->fecha_contratacion->format('Y-m-d') : '' }}">
                    </div>
                    <div class="col-12">
                        <hr class="my-1">
                        <p class="text-secondary small mb-0">Dejar en blanco si no deseas cambiar la contraseña.</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nueva contraseña (opcional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Actualizar</button>
                </div>
            </form>
        </x-modal-crud>

        <x-modal-crud id="modalEliminarEmpleado{{ $empleado->id }}" titulo="Eliminar Empleado" tamano="modal-sm">
            <p class="text-secondary small">¿Estás seguro de eliminar a <strong>{{ $empleado->nombre }}</strong>? Su
                cuenta de acceso quedará desactivada.</p>
            <form action="{{ route('empleados.destroy', $empleado) }}" method="POST"
                class="d-flex justify-content-end gap-2 mt-3">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"
                    data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sí, eliminar</button>
            </form>
        </x-modal-crud>
    @endforeach

    <x-modal-crud id="modalCrearEmpleado" titulo="Registrar Empleado" tamano="modal-lg">
        <form action="{{ route('empleados.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Correo de acceso</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Contraseña</label>
                    <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres"
                        required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Identidad (opcional)</label>
                    <input type="text" name="identidad" class="form-control" value="{{ old('identidad') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="1" selected>Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Cargo</label>
                    <input type="text" name="cargo" class="form-control" value="{{ old('cargo') }}"
                        placeholder="Ej. Supervisor de Recolección" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Fecha de contratación</label>
                    <input type="date" name="fecha_contratacion" class="form-control"
                        value="{{ old('fecha_contratacion') }}">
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
