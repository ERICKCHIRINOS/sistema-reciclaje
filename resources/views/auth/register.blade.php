<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="h4 fw-bold mb-1">Crear cuenta</h1>
        <p class="text-secondary small mb-0">Completa tus datos para registrarte en CicloDEC</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nombre completo</label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Tu nombre"
                   required
                   autofocus
                   autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tipo_cliente" class="form-label fw-semibold small">Tipo de cliente</label>
            <select id="tipo_cliente"
                    name="tipo_cliente"
                    class="form-select @error('tipo_cliente') is-invalid @enderror"
                    required>
                <option value="Persona" {{ old('tipo_cliente', 'Persona') === 'Persona' ? 'selected' : '' }}>Persona</option>
                <option value="Empresa" {{ old('tipo_cliente') === 'Empresa' ? 'selected' : '' }}>Empresa</option>
            </select>
            @error('tipo_cliente')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 {{ old('tipo_cliente') === 'Empresa' ? '' : 'd-none' }}" id="grupo_nombre_empresa">
            <label for="nombre_empresa" class="form-label fw-semibold small">Nombre de la empresa</label>
            <input id="nombre_empresa"
                   type="text"
                   name="nombre_empresa"
                   value="{{ old('nombre_empresa') }}"
                   maxlength="150"
                   class="form-control @error('nombre_empresa') is-invalid @enderror"
                   placeholder="Nombre de la empresa">
            @error('nombre_empresa')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Correo electrónico</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nombre@ejemplo.com"
                   required
                   autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label fw-semibold small">Teléfono</label>
            <input id="telefono"
                   type="text"
                   name="telefono"
                   value="{{ old('telefono') }}"
                   class="form-control @error('telefono') is-invalid @enderror"
                   placeholder="+504 0000-0000"
                   required>
            @error('telefono')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="direccion" class="form-label fw-semibold small">Dirección</label>
            <input id="direccion"
                   type="text"
                   name="direccion"
                   value="{{ old('direccion') }}"
                   class="form-control @error('direccion') is-invalid @enderror"
                   placeholder="Ciudad, colonia"
                   required>
            @error('direccion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Contraseña</label>
            <input id="password"
                   type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Ingrese su contraseña"
                   required
                   autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">Confirmar contraseña</label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   class="form-control @error('password_confirmation') is-invalid @enderror"
                   placeholder="Confirme su contraseña"
                   required
                   autocomplete="new-password">
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-success rounded-pill py-2 fw-semibold">
                Registrarse
            </button>
        </div>

        <p class="text-center text-secondary small mb-0">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">
                Inicia sesión
            </a>
        </p>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectTipo = document.getElementById('tipo_cliente');
            const grupoEmpresa = document.getElementById('grupo_nombre_empresa');
            const inputEmpresa = document.getElementById('nombre_empresa');

            function alternarEmpresa() {
                if (selectTipo.value === 'Empresa') {
                    grupoEmpresa.classList.remove('d-none');
                    inputEmpresa.setAttribute('required', 'required');
                } else {
                    grupoEmpresa.classList.add('d-none');
                    inputEmpresa.removeAttribute('required');
                    inputEmpresa.value = '';
                }
            }

            selectTipo.addEventListener('change', alternarEmpresa);
            alternarEmpresa();
        });
    </script>
</x-guest-layout>