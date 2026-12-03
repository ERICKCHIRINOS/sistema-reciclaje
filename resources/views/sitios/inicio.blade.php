@extends('layouts.publico')

@section('titulo', 'CicloDEC - Gestión integral de reciclaje')

@section('contenido')
    <header id="heroInicioCicloDEC" class="py-5 bg-white border-bottom">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">

                {{-- Columna izquierda: Mensaje principal y acciones --}}
                <div class="col-lg-6">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">
                        Economía circular en acción
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Transformamos tus residuos reciclables en impacto positivo
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Recolección programada, clasificación técnica, almacenamiento, procesamiento y comercialización responsable para hogares, comercios y empresas.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button"
                                class="btn btn-success btn-lg rounded-pill px-4 fw-semibold"
                                data-bs-toggle="modal"
                                data-bs-target="#modalSolicitudCicloDEC">
                            Solicitar recolección
                        </button>
                        <a href="{{ route('sitios.paquetes.index') }}"
                           class="btn btn-outline-success btn-lg rounded-pill px-4 fw-semibold">
                            Ver paquetes
                        </a>
                    </div>
                </div>

                {{-- Columna derecha: Carrusel visual de CicloDEC --}}
                <div class="col-lg-6">
                    <div id="carruselHeroCicloDEC" class="carousel slide shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">

                        <div id="indicadoresCarruselCicloDEC" class="carousel-indicators">
                            <button type="button" data-bs-target="#carruselHeroCicloDEC" data-bs-slide-to="0" class="active"
                                aria-current="true" aria-label="Diapositiva 1"></button>
                            <button type="button" data-bs-target="#carruselHeroCicloDEC" data-bs-slide-to="1"
                                aria-label="Diapositiva 2"></button>
                            <button type="button" data-bs-target="#carruselHeroCicloDEC" data-bs-slide-to="2"
                                aria-label="Diapositiva 3"></button>
                        </div>

                        <div class="carousel-inner">
                            <div class="carousel-item active" data-bs-interval="4000">
                                <img src="{{ asset('imagenesgaleria/image-1-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="Recolección y gestión integral de reciclaje con CicloDEC">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                    <h2 class="h5 fw-bold mb-1">Gestión integral de reciclaje</h2>
                                    <p class="small mb-2">Recolección, clasificación y comercialización responsable.</p>
                                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3"
                                        data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                        Solicitar recolección
                                    </button>
                                </div>
                            </div>

                            <div class="carousel-item" data-bs-interval="4000">
                                <img src="{{ asset('imagenesgaleria/image-2-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="Clasificación de materiales reciclables">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                    <h2 class="h5 fw-bold mb-1">Materiales clasificados con claridad</h2>
                                    <p class="small mb-2">Plásticos, cartón, metales y vidrio gestionados de forma ordenada.</p>
                                    <a href="{{ route('sitios.materiales') }}" class="btn btn-light btn-sm rounded-pill px-3">Ver materiales</a>
                                </div>
                            </div>

                            <div class="carousel-item" data-bs-interval="4000">
                                <img src="{{ asset('imagenesgaleria/image-3-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="Planes y paquetes comerciales de CicloDEC">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                    <h2 class="h5 fw-bold mb-1">Soluciones para hogares y empresas</h2>
                                    <p class="small mb-2">Conoce nuestros paquetes y programa tu recolección en pocos pasos.</p>
                                    <a href="{{ route('sitios.paquetes.index') }}" class="btn btn-success btn-sm rounded-pill px-3">
                                        Ver paquetes
                                    </a>
                                </div>
                            </div>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carruselHeroCicloDEC"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carruselHeroCicloDEC"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </header>
@endsection