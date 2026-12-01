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

            {{-- Mucha, hay que descomentar cuando se reciba la colección $paquetes desde la base de datos:
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 align-items-stretch justify-content-center">
                @foreach ($paquetes as $paquete)
                    ...
                @endforeach
            </div>
            --}}

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 align-items-stretch justify-content-center">
                @for ($i = 1; $i <= 5; $i++)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm bg-white rounded-4 p-3">
                            <div class="card-body d-flex flex-column">
                                {{-- Duración del paquete: {{ $paquete->duracion }} --}}
                                <span class="badge text-bg-light border text-dark align-self-start mb-3">
                                    Duración ejemplo (ej. Mensual)
                                </span>

                                {{-- Nombre del paquete: {{ $paquete->nombre }} --}}
                                <h2 class="h4 fw-bold mb-2">
                                    Nombre del paquete #{{ $i }}
                                </h2>

                                {{-- Precio del paquete: L {{ number_format($paquete->precio, 2) }} --}}
                                <div class="mb-3">
                                    <span class="h3 fw-bold text-success">L 0.00</span>
                                    <span class="text-secondary small">/ {{-- {{ $paquete->duracion }} --}} periodo</span>
                                </div>

                                {{-- Descripción del paquete: {{ $paquete->descripcion }} --}}
                                <p class="text-secondary small mb-4">
                                    Descripción breve del servicio de recolección, clasificación y manejo de materiales
                                    reciclables incluidos en este plan.
                                </p>

                                {{-- Materiales asociados (relación belongsToMany):
                                <div class="mb-4 flex-grow-1">
                                    <div class="small fw-semibold text-dark mb-2">Materiales incluidos:</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($paquete->materiales as $material)
                                            <span class="badge rounded-pill text-bg-light border text-secondary">
                                                {{ $material->nombre }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                --}}
                                <div class="mb-4 flex-grow-1">
                                    <div class="small fw-semibold text-dark mb-2">Materiales incluidos:</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge rounded-pill text-bg-light border text-secondary">Cartón</span>
                                        <span class="badge rounded-pill text-bg-light border text-secondary">Papel</span>
                                        <span class="badge rounded-pill text-bg-light border text-secondary">Plástico</span>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    {{-- Ruta con modelo real: {{ route('sitios.paquetes.detalle', $paquete) }} --}}
                                    <a href="{{ route('sitios.paquetes.detalle') }}"
                                        class="btn btn-outline-success rounded-pill fw-semibold">
                                        Ver detalles del paquete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>
@endsection
