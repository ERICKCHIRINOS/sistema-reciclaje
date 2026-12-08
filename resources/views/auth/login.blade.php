<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="h4 fw-bold mb-1">Iniciar sesión</h1>
        <p class="text-secondary small mb-0">Ingresa tus credenciales para acceder a tu panel</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small mb-3" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Correo electrónico</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nombre@ejemplo.com"
                   required
                   autofocus
                   autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label fw-semibold small mb-0">Contraseña</label>
                @if (Route::has('password.request'))
                    {{-- <a class="small text-success text-decoration-none" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a> --}}
                @endif
            </div>
            <input id="password"
                   type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Ingrese su contraseña"
                   required
                   autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4 form-check">
            <input id="remember_me"
                   type="checkbox"
                   name="remember"
                   class="form-check-input">
            <label for="remember_me" class="form-check-label small text-secondary">
                Recordarme en este dispositivo
            </label>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-success rounded-pill py-2 fw-semibold">
                Iniciar sesión
            </button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-secondary small mb-0">
                ¿Aún no tienes cuenta?
                <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">
                    Regístrate aquí
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>