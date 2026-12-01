@extends('layouts.publico')

@section('titulo', 'Nosotros - CicloDEC')

@section('contenido')
    <section id="nosotrosCicloDEC" class="py-5 bg-light">
        <div class="container">
            {{-- Encabezado principal --}}
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Nuestra identidad</span>
                    <h1 class="display-5 fw-bold mb-3">Sobre CicloDEC</h1>
                    <p class="lead text-secondary mb-0">
                        Somos una iniciativa dedicada a la gestión integral de materiales reciclables, impulsando la
                        economía circular y el aprovechamiento responsable de residuos.
                    </p>
                </div>
            </div>

            {{-- Historia / Quiénes somos --}}
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="text-uppercase small fw-semibold text-success">Quiénes somos</span>
                        <h2 class="h3 fw-bold mt-1 mb-3">Comprometidos con una gestión clara y trazable</h2>
                        <p class="text-secondary mb-3">
                            Texto provisional sobre el origen y propósito de CicloDEC: cómo nació la operación para conectar
                            hogares, comercios y empresas con procesos ordenados de recolección, clasificación, transporte y
                            procesamiento.
                        </p>
                        <p class="text-secondary mb-0">
                            Segundo párrafo provisional sobre el impacto ambiental, la transparencia en el pesaje de
                            materiales y el compromiso con clientes y aliados locales.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <div class="p-3 bg-light rounded-4 border text-center overflow-hidden">
                            <img src="{{ asset('reciclaje-boy.jfif') }}" alt="Equipo de CicloDEC"
                                class="img-fluid rounded-3 object-fit-cover w-100" style="max-height: 360px;">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Misión y Visión --}}
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body">
                            <span class="badge text-bg-success rounded-pill px-3 py-1 mb-3">Misión</span>
                            <h2 class="h4 fw-bold mb-3">Nuestro propósito diario</h2>
                            <p class="text-secondary mb-0">
                                Texto provisional de misión: brindar soluciones eficientes y confiables de recolección,
                                clasificación y gestión integral de materiales reciclables, facilitando la participación
                                activa de hogares, comercios e instituciones.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success rounded-pill px-3 py-1 mb-3">Visión</span>
                            <h2 class="h4 fw-bold mb-3">Hacia dónde vamos</h2>
                            <p class="text-secondary mb-0">
                                Texto provisional de visión: consolidarnos como un referente regional en economía circular y
                                recuperación de residuos, destacando por nuestra trazabilidad operativa, calidad de servicio
                                e impacto sostenible.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pilares / Valores --}}
            <div class="mb-5">
                <div class="text-center mb-4">
                    <h2 class="h3 fw-bold mb-2">Nuestros pilares de trabajo</h2>
                    <p class="text-secondary small mb-0">Principios que guían cada operación de reciclaje.</p>
                </div>

                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-2">Trazabilidad y orden</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: control claro por operación, material clasificado y registro
                                    transparente de cantidades gestionadas.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-2">Responsabilidad ambiental</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: reducción de desechos en vertederos mediante la reincorporación
                                    efectiva de materiales a cadenas productivas.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-2">Puntualidad y cercanía</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: atención adaptada a los horarios y volúmenes de cada cliente
                                    residencial, comercial o empresarial.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Llamado a la acción --}}
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <h2 class="h3 fw-bold mb-2">Forma parte del ciclo</h2>
                        <p class="text-secondary mb-4">
                            Conoce nuestros servicios operativos o solicita una recolección inicial para tu hogar o empresa.
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar recolección
                            </button>
                            <a href="{{ route('sitios.servicios') }}"
                                class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                                Ver servicios
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
