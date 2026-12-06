<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="h4 fw-bold mb-1">Verifica tu correo</h1>
        <p class="text-secondary small mb-0">Confirma tu dirección para activar tu cuenta</p>
    </div>

    <div class="mb-3 text-muted small">
        ¡Gracias por registrarte! Antes de comenzar, ¿podrías verificar tu dirección de correo electrónico haciendo clic en el enlace que te acabamos de enviar? Si no recibiste el correo, con gusto te enviaremos otro.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small mb-3" role="alert">
            Se ha enviado un nuevo enlace de verificación a la dirección de correo electrónico que proporcionaste durante el registro.
        </div>
    @endif

    <div class="d-grid gap-2 mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div class="d-grid">
                <button type="submit" class="btn btn-success rounded-pill py-2 fw-semibold">
                    Reenviar correo de verificación
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center mt-2">
            @csrf

            <button type="submit" class="btn btn-link btn-sm text-secondary text-decoration-none">
                Cerrar sesión
            </button>
        </form>
    </div>
</x-guest-layout>