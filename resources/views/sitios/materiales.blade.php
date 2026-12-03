@extends('layouts.publico')

@section('titulo', 'Materiales Reciclables - CicloDEC')

@section('contenido')
    <section id="catalogoMaterialesCicloDEC" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Clasificación y tarifas</span>
                    <h1 class="display-5 fw-bold mb-3">Materiales reciclables aceptados</h1>
                    <p class="lead text-secondary mb-0">
                        Conoce los materiales que recolectamos, clasificamos y procesamos, junto con sus unidades de medida y tarifas de referencia.
                    </p>
                </div>
            </div>

            {{-- Tarjetas resumen por categoría (plásticos, papel/cartón, metales, vidrio) --}}
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success mb-2">Categoría</span>
                            <h2 class="h5 fw-bold mb-2">Plásticos</h2>
                            <p class="text-secondary small mb-0">
                                Envases PET, HDPE, bolsas limpias y plásticos rígidos previamente separados.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success mb-2">Categoría</span>
                            <h2 class="h5 fw-bold mb-2">Papel y cartón</h2>
                            <p class="text-secondary small mb-0">
                                Cartón corrugado, papel de archivo, cuadernos, periódicos y empaques secos.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success mb-2">Categoría</span>
                            <h2 class="h5 fw-bold mb-2">Metales</h2>
                            <p class="text-secondary small mb-0">
                                Latas de aluminio, hojalata, chatarra liviana y piezas metálicas clasificadas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success mb-2">Categoría</span>
                            <h2 class="h5 fw-bold mb-2">Vidrio</h2>
                            <p class="text-secondary small mb-0">
                                Botellas y frascos de vidrio enteros, limpios y sin residuos orgánicos.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla de materiales y precios de referencia --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-bottom p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Tarifario de referencia por material</h2>
                        <p class="text-secondary small mb-0">
                            Valores sujetos a verificación de limpieza, clasificación y pesaje en recepción.
                        </p>
                    </div>
                    <button type="button"
                            class="btn btn-success rounded-pill px-4 fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#modalSolicitudCicloDEC">
                        Solicitar recolección
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Material</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th>Unidad de medida</th>
                                <th class="text-end pe-4">Precio de referencia</th>
                            </tr>
                        </thead>

<tbody>
    @forelse ($materiales as $material)
        <tr>
            <td class="ps-4 fw-semibold">{{ $material->nombre }}</td>
            <td>
                <span class="badge text-bg-light border text-dark">
                    {{ $material->categoria }}
                </span>
            </td>
            <td class="text-secondary small">{{ $material->descripcion }}</td>
            <td class="text-capitalize">{{ $material->unidad_medida }}</td>
            <td class="text-end pe-4 fw-bold text-success">
                L {{ number_format($material->precio_referencia, 2) }}
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-secondary py-4">
                No hay materiales disponibles en este momento.
            </td>
        </tr>
    @endforelse
</tbody>

                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection