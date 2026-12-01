@extends('layouts.publico')

{{-- Título dinámico: @section('titulo', $paquete->nombre . ' - CicloDEC') --}}
@section('titulo', $paquete->nombre . ' - CicloDEC')

@section('contenido')
    <section id="detallePaqueteCicloDEC" class="py-5 bg-white">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('sitios.paquetes.index') }}" class="text-success text-decoration-none">Paquetes</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $paquete->nombre }}
                    </li>
                </ol>
            </nav>

            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    Duración: {{ $paquete->duracion }}
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">
                        Frecuencia / Duración
                    </span>

                    <h1 class="display-5 fw-bold mb-3">
                        {{ $paquete->nombre }}
                    </h1>

                    <p class="lead text-secondary mb-4">
                    {{ $paquete->descripcion }}
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="small text-secondary mb-1">Tarifa del paquete</div>
                                <div class="h5 fw-bold text-success mb-0">
                                    L {{ number_format($paquete->precio, 2) }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="small text-secondary mb-1">Duración / Periodicidad</div>
                                <div class="h5 fw-bold mb-0">
                                    {{ $paquete->duracion }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 class="h5 fw-bold mb-3">Materiales cubiertos en este paquete</h2>

                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($paquete->materiales as $material)
                            <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                                ✓ {{ $material->nombre }}
                            </span>
                        @empty
                            <p class="text-secondary small mb-0">No hay materiales asociados aún.</p>
                        @endforelse
                    </div>
                   
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow rounded-4 p-4 bg-light">
                        <div class="card-body">
                            <span class="text-uppercase small fw-semibold text-success">Solicitud de servicio</span>
                            <h3 class="h4 fw-bold mt-1 mb-3">
                                {{ $paquete->nombre }}
                            </h3>
                            <p class="text-secondary small mb-4">
                                Agenda una evaluación o recolección inicial con nuestro equipo. Te confirmaremos
                                disponibilidad y horarios en tu zona.
                            </p>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success btn-lg rounded-pill fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                    Solicitar este paquete
                                </button>
                                <a href="{{ route('sitios.paquetes.index') }}"
                                    class="btn btn-outline-secondary rounded-pill">
                                    Volver al catálogo de paquetes
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
