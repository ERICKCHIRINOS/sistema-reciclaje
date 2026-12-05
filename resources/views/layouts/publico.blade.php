<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo', 'CicloDEC - Gestión integral de reciclaje')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-light text-dark min-vh-100 d-flex flex-column">

    {{-- Barra de navegación --}}
    <x-navbar-publico />

    {{-- Contenido de cada vista --}}
    <main class="flex-grow-1">
        @yield('contenido')
    </main>

    {{-- Pie de página --}}
    <footer id="piePaginaCicloDEC" class="mt-auto py-5 bg-white border-top">
        <div id="contenedorPiePaginaCicloDEC" class="container">
            <div class="row g-4 justify-content-between">

                <div id="bloqueMarcaPieCicloDEC" class="col-lg-5">
                    <h2 class="h4 fw-bold text-success mb-2">CicloDEC</h2>
                    <p class="text-secondary small mb-3">
                        Gestión integral de materiales reciclables: recolección, clasificación, almacenamiento,
                        procesamiento y comercialización responsable para hogares, comercios e instituciones.
                    </p>
                    <button id="botonPieSolicitudCicloDEC" type="button"
                        class="btn btn-success btn-sm rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
                        data-bs-target="#modalSolicitudCicloDEC">
                        Solicitar recolección
                    </button>
                </div>

                <div id="bloqueEnlacesPieCicloDEC" class="col-6 col-lg-3">
                    <h3 class="h6 fw-bold mb-3">Explorar</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="{{ route('sitios.inicio') }}"
                                class="text-secondary text-decoration-none">Inicio</a></li>
                        <li><a href="{{ route('sitios.inicio') }}#nosotros"
                                class="text-secondary text-decoration-none">Nosotros</a></li>
                        <li><a href="{{ route('sitios.inicio') }}#servicios"
                                class="text-secondary text-decoration-none">Servicios</a></li>
                        <li><a href="{{ route('sitios.inicio') }}#galeria"
                                class="text-secondary text-decoration-none">Galería</a></li>
                        <li><a href="{{ route('sitios.materiales') }}"
                                class="text-secondary text-decoration-none">Materiales</a></li>
                        <li><a href="{{ route('sitios.paquetes.index') }}"
                                class="text-secondary text-decoration-none">Paquetes</a></li>
                        <li><a href="{{ route('sitios.contacto') }}"
                                class="text-secondary text-decoration-none">Contacto</a></li>
                    </ul>
                </div>

                <div id="bloqueRedesContactoPieCicloDEC" class="col-6 col-lg-4">
                    <h3 class="h6 fw-bold mb-3">Contacto y redes sociales</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-secondary small mb-3">
                        <li>Correo: contacto@ciclodec.com</li>
                        <li>Teléfono / WhatsApp: +504 0000-0000</li>
                        <li>Horario: Lun - Sáb · 7:30 a.m. - 5:00 p.m.</li>
                    </ul>

                    <div id="enlacesRedesSocialesCicloDEC" class="d-flex flex-wrap gap-2">
                        <a id="redFacebookCicloDEC" href="https://facebook.com" target="_blank"
                            rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-pill px-3">Facebook</a>
                        <a id="redInstagramCicloDEC" href="https://instagram.com" target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-dark btn-sm rounded-pill px-3">Instagram</a>
                        <a id="redWhatsAppCicloDEC" href="https://whatsapp.com" target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-success btn-sm rounded-pill px-3">WhatsApp</a>
                    </div>
                </div>

            </div>

            <hr id="divisorDerechosPieCicloDEC" class="my-4">

            <div id="barraDerechosPieCicloDEC"
                class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary small">
                <p class="mb-0">&copy; {{ date('Y') }} CicloDEC. Todos los derechos reservados.</p>
                <p class="mb-0">Economía circular y gestión responsable de residuos.</p>
            </div>
        </div>
    </footer>

    {{-- Modal de solicitud --}}
    <div class="modal fade" id="modalSolicitudCicloDEC" tabindex="-1" aria-labelledby="tituloModalSolicitudCicloDEC"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow">

                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                    <div>
                        <span class="badge text-bg-success rounded-pill px-3 py-1 mb-2">Solicitud en línea</span>
                        <h2 class="modal-title h4 fw-bold" id="tituloModalSolicitudCicloDEC">
                            Solicita información o programa tu recolección
                        </h2>
                    </div>
                    <button id="botonCerrarModalSolicitudCicloDEC" type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <form id="formularioSolicitudCicloDEC" action="#" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tipoSolicitudCicloDEC" class="form-label fw-semibold small">Tipo de
                                    solicitud</label>
                                <select id="tipoSolicitudCicloDEC" name="tipo_solicitud" class="form-select" required>
                                    <option value="" selected disabled>Selecciona una opción...</option>
                                    <option value="recoleccion_puntual">Solicitar recolección puntual</option>
                                    <option value="paquete_comercial">Contratar paquete comercial</option>
                                    <option value="informacion_general">Solicitar información o cotización</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="paqueteInteresCicloDEC" class="form-label fw-semibold small">Plan o
                                    modalidad</label>
                                <select id="paqueteInteresCicloDEC" name="paquete_interes" class="form-select">
                                    <option value="basico">Plan Básico (Hogar / Puntual)</option>
                                    <option value="comercial">Plan Comercial (Comercios)</option>
                                    <option value="corporativo">Plan Corporativo (Empresas)</option>
                                    <option value="solo_consulta">Solo consulta informativa</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="nombreClienteCicloDEC" class="form-label fw-semibold small">Nombre
                                    completo o empresa</label>
                                <input type="text" id="nombreClienteCicloDEC" name="nombre_cliente"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="telefonoClienteCicloDEC" class="form-label fw-semibold small">Teléfono o
                                    WhatsApp</label>
                                <input type="tel" id="telefonoClienteCicloDEC" name="telefono_cliente"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="correoClienteCicloDEC" class="form-label fw-semibold small">Correo
                                    electrónico</label>
                                <input type="email" id="correoClienteCicloDEC" name="correo_cliente"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="fechaRetiroCicloDEC" class="form-label fw-semibold small">Fecha
                                    preferida</label>
                                <input type="date" id="fechaRetiroCicloDEC" name="fecha_retiro"
                                    class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="direccionRetiroCicloDEC" class="form-label fw-semibold small">Dirección de
                                    recolección</label>
                                <input type="text" id="direccionRetiroCicloDEC" name="direccion_retiro"
                                    class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="observacionesSolicitudCicloDEC"
                                    class="form-label fw-semibold small">Detalles adicionales</label>
                                <textarea id="observacionesSolicitudCicloDEC" name="observaciones" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="aceptarContactoCicloDEC"
                                        required>
                                    <label class="form-check-label text-secondary small"
                                        for="aceptarContactoCicloDEC">
                                        Acepto ser contactado por CicloDEC para coordinar mi solicitud.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer border-top-0 px-4 pb-4 pt-2">
                    <button id="botonCancelarSolicitudCicloDEC" type="button"
                        class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button id="botonEnviarSolicitudCicloDEC" type="submit" form="formularioSolicitudCicloDEC"
                        class="btn btn-success rounded-pill px-4 fw-semibold">Enviar solicitud</button>
                </div>

            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
