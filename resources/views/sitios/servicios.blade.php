@extends('layouts.publico')

@section('titulo', 'Servicios - CicloDEC')

@section('contenido')
    <section id="serviciosCicloDEC" class="py-5 bg-light">
        <div class="container">
            {{-- Encabezado --}}
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Operaciones de reciclaje</span>
                    <h1 class="display-5 fw-bold mb-3">Nuestros servicios</h1>
                    <p class="lead text-secondary mb-0">
                        Conoce los tipos de operación que realizamos para hogares, comercios, oficinas y empresas.
                    </p>
                </div>
            </div>

            {{-- Los 5 tipos de operación reales del Módulo 7 --}}
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center mb-5">
                {{-- 1. Recolección --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light border text-success align-self-start mb-3">01 ·
                                Operación</span>
                            <h2 class="h4 fw-bold mb-2">Recolección</h2>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Retiro programado o puntual de
                                materiales reciclables en la ubicación del cliente.
                            </p>
                            <a href="{{ route('sitios.paquetes.index') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Ver paquetes disponibles →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 2. Clasificación --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light border text-success align-self-start mb-3">02 ·
                                Operación</span>
                            <h2 class="h4 fw-bold mb-2">Clasificación</h2>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Separación y categorización de
                                materiales reciclables según su tipo y estado.
                            </p>
                            <a href="{{ route('sitios.materiales') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Ver materiales aceptados →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 3. Transporte --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light border text-success align-self-start mb-3">03 ·
                                Operación</span>
                            <h2 class="h4 fw-bold mb-2">Transporte</h2>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Traslado seguro y coordinado de los
                                lotes de materiales desde el punto de origen.
                            </p>
                            <button type="button"
                                class="btn btn-link text-success fw-semibold small text-decoration-none p-0 text-start"
                                data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar operación →
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 4. Procesamiento --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light border text-success align-self-start mb-3">04 ·
                                Operación</span>
                            <h2 class="h4 fw-bold mb-2">Procesamiento</h2>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Acondicionamiento y preparación
                                técnica de los materiales recuperados.
                            </p>
                            <a href="{{ route('sitios.materiales') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Consultar tarifas de referencia →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 5. Gestión integral --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light border text-success align-self-start mb-3">05 · Operación
                                completa</span>
                            <h2 class="h4 fw-bold mb-2">Gestión integral</h2>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cobertura completa de recolección,
                                clasificación, transporte y procesamiento de materiales.
                            </p>
                            <button type="button"
                                class="btn btn-link text-success fw-semibold small text-decoration-none p-0 text-start"
                                data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar gestión integral →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bloque de llamado a la acción --}}
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="h3 fw-bold mb-2">¿Listo para programar una operación de reciclaje?</h2>
                        <p class="text-secondary mb-0">
                            Puedes solicitar materiales individuales, contratar un paquete comercial o combinar ambos
                            esquemas según tus necesidades.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal"
                            data-bs-target="#modalSolicitudCicloDEC">
                            Solicitar servicio
                        </button>
                        <a href="{{ route('sitios.paquetes.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            Ver paquetes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
