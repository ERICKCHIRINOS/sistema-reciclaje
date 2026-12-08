<section>
    <header class="mb-3">
        <h2 class="h5 fw-medium text-dark">
            {{ __('Eliminar cuenta') }}
        </h2>

        <p class="small text-muted mb-0">
            {{ __('Una vez que se elimine tu cuenta, todos sus recursos y datos se borrarán de forma permanente. Antes de eliminar tu cuenta, descarga cualquier dato o información que desees conservar.') }}
        </p>
    </header>

    <button type="button"
            class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#confirmUserDeletionModal">
        {{ __('Eliminar cuenta') }}
    </button>

    <!-- Modal de confirmación -->
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title" id="confirmUserDeletionModalLabel">
                        {{ __('¿Estás seguro de que deseas eliminar tu cuenta?') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <p class="small text-muted">
                        {{ __('Una vez que se elimine tu cuenta, todos sus recursos y datos se borrarán de forma permanente. Por favor, ingresa tu contraseña para confirmar que deseas eliminar tu cuenta de forma permanente.') }}
                    </p>

                    <div class="mt-3">
                        <label for="delete_account_password" class="visually-hidden">{{ __('Contraseña') }}</label>
                        <input id="delete_account_password"
                               name="password"
                               type="password"
                               class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                               placeholder="{{ __('Contraseña') }}"
                               required>
                        @if ($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">
                                {{ $errors->userDeletion->first('password') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('Cancelar') }}
                    </button>

                    <button type="submit" class="btn btn-danger">
                        {{ __('Eliminar cuenta') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('confirmUserDeletionModal');
                if (modalEl && window.bootstrap) {
                    new window.bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
</section>