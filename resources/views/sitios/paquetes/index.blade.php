@extends('layouts.publico')

@section('titulo', 'Paquetes de Reciclaje - CicloDEC')

@section('contenido')
    <section id="catalogoPaquetesCicloDEC" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Soluciones a tu medida</span>
                    <h1 class="display-5 fw-bold mb-3">Paquetes de recolección</h1>
                    <p class="lead text-secondary mb-0">
                        Explora nuestras modalidades de recolección, clasificación y traslado diseñadas para hogares,
                        comercios y empresas.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 align-items-stretch justify-content-center">
                @forelse ($paquetes as $paquete)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm bg-white rounded-4 p-3">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-light border text-dark align-self-start mb-3">
                                    {{ $paquete->duracion }}
                                </span>

                                <h2 class="h4 fw-bold mb-2">
                                    {{ $paquete->nombre }}
                                </h2>

                                <div class="mb-3">
                                    <span class="h3 fw-bold text-success">L {{ number_format($paquete->precio, 2) }}</span>
                                    <span class="text-secondary small">/ {{ $paquete->duracion }}</span>
                                </div>

                                <p class="text-secondary small mb-4">
                                    {{ $paquete->descripcion }}
                                </p>

                                <div class="mb-4 flex-grow-1">
                                    <div class="small fw-semibold text-dark mb-2">Materiales incluidos:</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse ($paquete->materiales as $material)
                                            <span class="badge rounded-pill text-bg-light border text-secondary">
                                                {{ $material->nombre }}
                                            </span>
                                        @empty
                                            <span class="text-secondary small">Sin materiales asignados.</span>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <a href="{{ route('sitios.paquetes.detalle', $paquete) }}"
                                        class="btn btn-outline-success rounded-pill fw-semibold">
                                        Ver detalles del paquete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary py-5">
                        No hay paquetes comerciales disponibles en este momento.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
