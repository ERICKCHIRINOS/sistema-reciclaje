@extends('layouts.publico')

@section('titulo', 'Galería - CicloDEC')

@section('contenido')
    <section id="galeriaCicloDEC" class="py-5 bg-light">
        <div class="container">
            {{-- Encabezado --}}
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Nuestro trabajo en acción</span>
                    <h1 class="display-5 fw-bold mb-3">Galería de operaciones</h1>
                    <p class="lead text-secondary mb-0">
                        Registro visual de nuestras jornadas de recolección, clasificación de materiales, transporte y procesamiento en CicloDEC.
                    </p>
                </div>
            </div>

            {{-- Cuadrícula de fotografías --}}
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
                {{-- Foto 1 --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('image-1-landing.avif') }}"
                             class="card-img-top object-fit-cover"
                             style="height: 240px;"
                             alt="Jornada de recolección de materiales reciclables">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Recolección</span>
                            <h2 class="h5 fw-bold mb-2">Retiro programado en ruta</h2>
                            <p class="text-secondary small mb-0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Recolección ordenada en puntos residenciales y comerciales.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Foto 2 --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('image-2-landing.avif') }}"
                             class="card-img-top object-fit-cover"
                             style="height: 240px;"
                             alt="Clasificación de materiales reciclables">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Clasificación</span>
                            <h2 class="h5 fw-bold mb-2">Separación por categoría</h2>
                            <p class="text-secondary small mb-0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Inspección y clasificación técnica de plásticos, cartón, papel y metales.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Foto 3 --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('image-3-landing.avif') }}"
                             class="card-img-top object-fit-cover"
                             style="height: 240px;"
                             alt="Gestión integral y transporte de reciclaje">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Gestión integral</span>
                            <h2 class="h5 fw-bold mb-2">Acondicionamiento y traslado</h2>
                            <p class="text-secondary small mb-0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Preparación de lotes recuperados para su reincorporación industrial.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Espacios provisionales para futuras fotografías reales --}}
                @for ($i = 4; $i <= 6; $i++)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary small px-3 text-center"
                                 style="height: 240px;">
                                Espacio para fotografía #{{ $i }} (public/galeria-{{ $i }}.jpg)
                            </div>
                            <div class="card-body p-4">
                                <span class="badge text-bg-light border text-dark mb-2">Etapa operativa</span>
                                <h2 class="h5 fw-bold mb-2">Título de evidencia #{{ $i }}</h2>
                                <p class="text-secondary small mb-0">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Descripción breve de la actividad registrada.
                                </p>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Llamado a la acción --}}
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <h2 class="h3 fw-bold mb-2">¿Quieres sumar tu hogar o negocio?</h2>
                        <p class="text-secondary mb-4">
                            Programa una recolección o solicita información sobre nuestros paquetes y tarifas de materiales.
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button"
                                    class="btn btn-success rounded-pill px-4 fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar recolección
                            </button>
                            <a href="{{ route('sitios.paquetes.index') }}"
                               class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                                Ver paquetes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection