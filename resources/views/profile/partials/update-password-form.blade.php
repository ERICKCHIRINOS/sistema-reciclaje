<section>
    <header class="mb-3">
        <h2 class="h5 fw-medium text-dark">
            {{ __('Actualizar contraseña') }}
        </h2>

        <p class="small text-muted mb-0">
            {{ __('Asegúrate de que tu cuenta use una contraseña larga y aleatoria para mantenerse segura.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">{{ __('Contraseña actual') }}</label>
            <input id="update_password_current_password"
                   name="current_password"
                   type="password"
                   class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                   autocomplete="current-password">
            @if ($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('current_password') }}
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">{{ __('Nueva contraseña') }}</label>
            <input id="update_password_password"
                   name="password"
                   type="password"
                   class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                   autocomplete="new-password">
            @if ($errors->updatePassword->has('password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password') }}
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">{{ __('Confirmar contraseña') }}</label>
            <input id="update_password_password_confirmation"
                   name="password_confirmation"
                   type="password"
                   class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                   autocomplete="new-password">
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-success">
                {{ __('Guardar') }}
            </button>

            @if (session('status') === 'password-updated')
                <span id="password-updated-status" class="small text-success fw-medium">
                    {{ __('Guardado.') }}
                </span>
                <script>
                    setTimeout(() => {
                        const el = document.getElementById('password-updated-status');
                        if (el) el.style.display = 'none';
                    }, 2000);
                </script>
            @endif
        </div>
    </form>
</section>