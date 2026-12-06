<<x-guest-layout>
    <div class="mb-3 text-muted small">
        ¿Olvidaste tu contraseña? No te preocupes. Solo indícanos tu correo electrónico y te enviaremos un enlace para restablecerla y elegir una nueva.
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success small mb-3" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Correo electrónico</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nombre@ejemplo.com"
                   required
                   autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-success rounded-pill py-2 fw-semibold">
                Enviar enlace de restablecimiento
            </button>
        </div>
    </form>
</x-guest-layout>