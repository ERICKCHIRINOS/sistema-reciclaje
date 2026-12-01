@extends('layouts.publico')

@section('titulo', 'Contacto - CicloDEC')

@section('contenido')
    <section id="contactoCicloDEC" class="py-5 bg-light">
        <div class="container">
            {{-- Encabezado --}}
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Estamos para atenderte</span>
                    <h1 class="display-5 fw-bold mb-3">Contáctanos</h1>
                    <p class="lead text-secondary mb-0">
                        Escríbenos para resolver dudas sobre materiales aceptados, paquetes comerciales o programar una operación de recolección.
                    </p>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                {{-- Columna izquierda: Canales directos y ubicación --}}
                <div class="col-lg-5">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h2 class="h4 fw-bold mb-3">Información de atención</h2>
                                <p class="text-secondary small mb-4">
                                    Nuestro equipo responde consultas y coordina rutas de recolección dentro del horario operativo.
                                </p>

                                <ul class="list-unstyled d-grid gap-3 small mb-4">
                                    <li class="p-3 bg-light rounded-3">
                                        <div class="fw-bold text-dark mb-1">Correo electrónico</div>
                                        <div class="text-secondary">contacto@ciclodec.com</div>
                                    </li>
                                    <li class="p-3 bg-light rounded-3">
                                        <div class="fw-bold text-dark mb-1">Teléfono / WhatsApp</div>
                                        <div class="text-secondary">+504 0000-0000</div>
                                    </li>
                                    <li class="p-3 bg-light rounded-3">
                                        <div class="fw-bold text-dark mb-1">Horario de atención</div>
                                        <div class="text-secondary">Lunes a Sábado · 7:30 a.m. - 5:00 p.m.</div>
                                    </li>
                                    <li class="p-3 bg-light rounded-3">
                                        <div class="fw-bold text-dark mb-1">Ubicación / Centro de acopio</div>
                                        <div class="text-secondary">Dirección provisional de recepción y oficinas</div>
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <div class="small fw-semibold text-dark mb-2">Redes sociales</div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-outline-dark btn-sm rounded-pill px-3">Facebook</a>
                                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-outline-dark btn-sm rounded-pill px-3">Instagram</a>
                                    <a href="https://whatsapp.com" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-outline-success btn-sm rounded-pill px-3">WhatsApp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Columna derecha: Formulario de mensaje directo --}}
                <div class="col-lg-7">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body">
                            <h2 class="h4 fw-bold mb-1">Envíanos un mensaje</h2>
                            <p class="text-secondary small mb-4">
                                Completa los datos y te responderemos a la brevedad posible.
                            </p>

                            {{-- Action provisional hasta conectar controlador de contacto/solicitudes --}}
                            <form id="formularioContactoCicloDEC" action="#" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nombreContactoCicloDEC" class="form-label fw-semibold small">Nombre completo o empresa</label>
                                        <input type="text" id="nombreContactoCicloDEC" name="nombre" class="form-control" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="telefonoContactoCicloDEC" class="form-label fw-semibold small">Teléfono o WhatsApp</label>
                                        <input type="tel" id="telefonoContactoCicloDEC" name="telefono" class="form-control" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="correoContactoCicloDEC" class="form-label fw-semibold small">Correo electrónico</label>
                                        <input type="email" id="correoContactoCicloDEC" name="correo" class="form-control" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="asuntoContactoCicloDEC" class="form-label fw-semibold small">Motivo de consulta</label>
                                        <select id="asuntoContactoCicloDEC" name="asunto" class="form-select" required>
                                            <option value="" selected disabled>Selecciona una opción...</option>
                                            <option value="recoleccion">Programar recolección</option>
                                            <option value="paquetes">Información sobre paquetes</option>
                                            <option value="materiales">Consulta sobre materiales y tarifas</option>
                                            <option value="otro">Consulta general</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label for="mensajeContactoCicloDEC" class="form-label fw-semibold small">Mensaje</label>
                                        <textarea id="mensajeContactoCicloDEC" name="mensaje" class="form-control" rows="4" required></textarea>
                                    </div>

                                    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                                        <button type="button"
                                                class="btn btn-outline-success rounded-pill px-4"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalSolicitudCicloDEC">
                                            Abrir solicitud rápida
                                        </button>
                                        <button type="submit"
                                                class="btn btn-success rounded-pill px-4 fw-semibold">
                                            Enviar mensaje
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection