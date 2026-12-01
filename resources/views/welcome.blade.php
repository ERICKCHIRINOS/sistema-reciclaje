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

    {{-- Navbar original con anclajes intacta --}}
    <x-navbar-landing />

    <main class="flex-grow-1">

        {{-- 1. HERO + CARRUSEL (alineado con sitios/inicio.blade.php) --}}
        <header id="heroInicioCicloDEC" class="py-5 bg-white border-bottom">
            <div class="container py-lg-3">
                <div class="row align-items-center g-5">

                    <div class="col-lg-6">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">
                            Economía circular en acción
                        </span>
                        <h1 class="display-5 fw-bold mb-3">
                            Transformamos tus residuos reciclables en impacto positivo
                        </h1>
                        <p class="lead text-secondary mb-4">
                            Recolección programada, clasificación técnica, transporte, procesamiento y gestión integral para hogares, comercios y empresas.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <button type="button"
                                    class="btn btn-success btn-lg rounded-pill px-4 fw-semibold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar recolección
                            </button>
                            <a href="#paquetes"
                               class="btn btn-outline-success btn-lg rounded-pill px-4 fw-semibold">
                                Ver paquetes
                            </a>
                        </div>
                    </div>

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
                                    <img src="{{ asset('image-1-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                        style="height: 420px;" alt="Recolección y gestión integral de reciclaje con CicloDEC">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                        <h2 class="h5 fw-bold mb-1">Gestión integral de reciclaje</h2>
                                        <p class="small mb-2">Recolección, clasificación, transporte y procesamiento.</p>
                                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3"
                                            data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                            Solicitar recolección
                                        </button>
                                    </div>
                                </div>

                                <div class="carousel-item" data-bs-interval="4000">
                                    <img src="{{ asset('image-2-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                        style="height: 420px;" alt="Clasificación de materiales reciclables">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                        <h2 class="h5 fw-bold mb-1">Materiales clasificados con claridad</h2>
                                        <p class="small mb-2">Plásticos, cartón, papel, metales y vidrio gestionados con orden.</p>
                                        <a href="#materiales" class="btn btn-light btn-sm rounded-pill px-3">Ver materiales</a>
                                    </div>
                                </div>

                                <div class="carousel-item" data-bs-interval="4000">
                                    <img src="{{ asset('image-3-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                        style="height: 420px;" alt="Planes y paquetes comerciales de CicloDEC">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                        <h2 class="h5 fw-bold mb-1">Soluciones para hogares y empresas</h2>
                                        <p class="small mb-2">Conoce nuestros paquetes y programa tu recolección en pocos pasos.</p>
                                        <a href="#paquetes" class="btn btn-success btn-sm rounded-pill px-3">Ver paquetes</a>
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

        {{-- 2. NOSOTROS (alineado con sitios/nosotros.blade.php) --}}
        <section id="nosotros" class="py-5 bg-light border-top">
            <div id="contenedorPresentacionCicloDEC" class="container">

                <div id="encabezadoPresentacionCicloDEC" class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Nuestra identidad</span>
                        <h2 class="fw-bold mb-3">Sobre CicloDEC</h2>
                        <p class="text-secondary mb-0">
                            Somos una iniciativa dedicada a la gestión integral de materiales reciclables, impulsando la economía circular y el aprovechamiento responsable de residuos.
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 mb-4">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <span class="text-uppercase small fw-semibold text-success">Quiénes somos</span>
                            <h3 class="h4 fw-bold mt-1 mb-3">Comprometidos con una gestión clara y trazable</h3>
                            <p class="text-secondary mb-3">
                                Texto provisional sobre el origen y propósito de CicloDEC: cómo opera la organización para conectar hogares, comercios y empresas con procesos ordenados.
                            </p>
                            <p class="text-secondary mb-0">
                                Segundo párrafo provisional sobre impacto ambiental, pesaje transparente y compromiso con clientes y aliados locales.
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5 bg-light rounded-4 border text-center">
                                <p class="text-secondary small mb-0">
                                    Espacio reservado para fotografía del equipo, centro de acopio o flota de recolección
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                            <div class="card-body">
                                <span class="badge text-bg-success rounded-pill px-3 py-1 mb-3">Misión</span>
                                <h3 class="h5 fw-bold mb-2">Nuestro propósito diario</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional de misión: brindar soluciones eficientes y confiables de recolección, clasificación y gestión integral de materiales reciclables.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                            <div class="card-body">
                                <span class="badge text-bg-light border text-success rounded-pill px-3 py-1 mb-3">Visión</span>
                                <h3 class="h5 fw-bold mb-2">Hacia dónde vamos</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional de visión: consolidarnos como un referente regional en economía circular y recuperación responsable de residuos.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h6 fw-bold mb-2">Trazabilidad y orden</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: control claro por operación, material clasificado y registro de cantidades gestionadas.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h6 fw-bold mb-2">Responsabilidad ambiental</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: reducción de desechos mediante la reincorporación efectiva de materiales recuperados.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="card-body">
                                <h3 class="h6 fw-bold mb-2">Puntualidad y cercanía</h3>
                                <p class="text-secondary small mb-0">
                                    Texto provisional: atención adaptada a los horarios y volúmenes de cada cliente.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- 3. SERVICIOS: 5 tipos de operación reales del Módulo 7 (alineado con sitios/servicios.blade.php) --}}
        <section id="servicios" class="py-5 bg-white border-top">
            <div id="contenedorServiciosCicloDEC" class="container">

                <div id="encabezadoServiciosCicloDEC" class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Operaciones de reciclaje</span>
                        <h2 class="fw-bold mb-3">Nuestros servicios</h2>
                        <p class="text-secondary mb-0">
                            Conoce los tipos de operación que realizamos para hogares, comercios, oficinas y empresas.
                        </p>
                    </div>
                </div>

                <div id="listaServiciosCicloDEC" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-white border text-success align-self-start mb-3">01 · Operación</span>
                                <h3 class="h5 fw-bold mb-2">Recolección</h3>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Retiro programado o puntual de materiales reciclables en la ubicación del cliente.
                                </p>
                                <a href="#paquetes" class="text-success fw-semibold small text-decoration-none">
                                    Ver paquetes disponibles →
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-white border text-success align-self-start mb-3">02 · Operación</span>
                                <h3 class="h5 fw-bold mb-2">Clasificación</h3>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Separación y categorización de materiales reciclables según su tipo y estado.
                                </p>
                                <a href="#materiales" class="text-success fw-semibold small text-decoration-none">
                                    Ver materiales aceptados →
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-white border text-success align-self-start mb-3">03 · Operación</span>
                                <h3 class="h5 fw-bold mb-2">Transporte</h3>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Traslado seguro y coordinado de los lotes de materiales desde el punto de origen.
                                </p>
                                <button type="button"
                                        class="btn btn-link text-success fw-semibold small text-decoration-none p-0 text-start"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSolicitudCicloDEC">
                                    Solicitar operación →
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-white border text-success align-self-start mb-3">04 · Operación</span>
                                <h3 class="h5 fw-bold mb-2">Procesamiento</h3>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Acondicionamiento y preparación técnica de los materiales recuperados.
                                </p>
                                <a href="#materiales" class="text-success fw-semibold small text-decoration-none">
                                    Consultar tarifas de referencia →
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-white border text-success align-self-start mb-3">05 · Operación completa</span>
                                <h3 class="h5 fw-bold mb-2">Gestión integral</h3>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cobertura completa de recolección, clasificación, transporte y procesamiento de materiales.
                                </p>
                                <button type="button"
                                        class="btn btn-link text-success fw-semibold small text-decoration-none p-0 text-start"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSolicitudCicloDEC">
                                    Solicitar gestión integral →
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        {{-- 4. MATERIALES: alineado con sitios/materiales.blade.php y modelo Material --}}
        <section id="materiales" class="py-5 bg-light border-top">
            <div id="contenedorMaterialesCicloDEC" class="container">

                <div id="encabezadoMaterialesCicloDEC" class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Clasificación y tarifas</span>
                        <h2 class="fw-bold mb-3">Materiales reciclables aceptados</h2>
                        <p class="text-secondary mb-0">
                            Conoce los materiales que recolectamos, clasificamos y procesamos, junto con sus unidades de medida y tarifas de referencia.
                        </p>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="card-body">
                                <span class="badge text-bg-light border text-success mb-2">Categoría</span>
                                <h3 class="h5 fw-bold mb-2">Plásticos</h3>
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
                                <h3 class="h5 fw-bold mb-2">Papel y cartón</h3>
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
                                <h3 class="h5 fw-bold mb-2">Metales</h3>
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
                                <h3 class="h5 fw-bold mb-2">Vidrio</h3>
                                <p class="text-secondary small mb-0">
                                    Botellas y frascos de vidrio enteros, limpios y sin residuos orgánicos.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="card-header bg-white border-bottom p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div>
                            <h3 class="h5 fw-bold mb-1">Tarifario de referencia por material</h3>
                            <p class="text-secondary small mb-0">
                                Valores sujetos a verificación de limpieza, clasificación y pesaje en recepción.
                            </p>
                        </div>
                        <button type="button"
                                class="btn btn-success btn-sm rounded-pill px-4 fw-semibold"
                                data-bs-toggle="modal"
                                data-bs-target="#modalSolicitudCicloDEC">
                            Solicitar recolección
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table id="tablaPreciosMaterialesCicloDEC" class="table table-hover align-middle mb-0">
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
                                {{-- Descomentar cuando se reciba $materiales desde la BD:
                                @forelse ($materiales as $material)
                                    <tr>
                                        <td class="ps-4 fw-semibold">{{ $material->nombre }}</td>
                                        <td><span class="badge text-bg-light border text-dark">{{ $material->categoria }}</span></td>
                                        <td class="text-secondary small">{{ $material->descripcion }}</td>
                                        <td class="text-capitalize">{{ $material->unidad_medida }}</td>
                                        <td class="text-end pe-4 fw-bold text-success">L {{ number_format($material->precio_referencia, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">No hay materiales disponibles.</td>
                                    </tr>
                                @endforelse
                                --}}

                                @for ($i = 1; $i <= 6; $i++)
                                    <tr>
                                        {{-- Nombre: {{ $material->nombre }} --}}
                                        <td class="ps-4 fw-semibold">Material de ejemplo #{{ $i }}</td>

                                        {{-- Categoría: {{ $material->categoria }} --}}
                                        <td><span class="badge text-bg-light border text-dark">Categoría ejemplo</span></td>

                                        {{-- Descripción: {{ $material->descripcion }} --}}
                                        <td class="text-secondary small">Condiciones básicas de entrega, limpieza y clasificación del material reciclable.</td>

                                        {{-- Unidad de medida: {{ $material->unidad_medida }} --}}
                                        <td class="text-capitalize">kilogramo</td>

                                        {{-- Precio de referencia: L {{ number_format($material->precio_referencia, 2) }} --}}
                                        <td class="text-end pe-4 fw-bold text-success">L 0.00</td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>

        {{-- 5. PAQUETES: 5 paquetes reales + comentarios del modelo Paquete (alineado con sitios/paquetes/index.blade.php) --}}
        <section id="paquetes" class="py-5 bg-white border-top">
            <div id="contenedorPaquetesCicloDEC" class="container">

                <div id="encabezadoPaquetesCicloDEC" class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Soluciones a tu medida</span>
                        <h2 class="fw-bold mb-3">Paquetes de recolección</h2>
                        <p class="text-secondary mb-0">
                            Explora nuestras modalidades de recolección, clasificación y traslado diseñadas para hogares, comercios y empresas.
                        </p>
                    </div>
                </div>

                @php
                    $paquetesProvisionales = [
                        'Reciclaje residencial',
                        'Comercio sostenible',
                        'Oficina ecológica',
                        'Empresa responsable',
                        'Gestión integral',
                    ];
                @endphp

                {{-- Descomentar cuando se reciba la colección $paquetes desde la base de datos:
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 align-items-stretch justify-content-center">
                    @foreach ($paquetes as $paquete)
                        ...
                    @endforeach
                </div>
                --}}

                <div id="listaPaquetesCicloDEC" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 align-items-stretch justify-content-center">
                    @foreach ($paquetesProvisionales as $nombrePaquete)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm bg-light rounded-4 p-3">
                                <div class="card-body d-flex flex-column">
                                    {{-- Duración del paquete: {{ $paquete->duracion }} --}}
                                    <span class="badge text-bg-white border text-dark align-self-start mb-3">
                                        Duración ejemplo (ej. Mensual)
                                    </span>

                                    {{-- Nombre del paquete: {{ $paquete->nombre }} --}}
                                    <h3 class="h4 fw-bold mb-2">
                                        {{ $nombrePaquete }}
                                    </h3>

                                    {{-- Precio del paquete: L {{ number_format($paquete->precio, 2) }} --}}
                                    <div class="mb-3">
                                        <span class="h3 fw-bold text-success">L 0.00</span>
                                        <span class="text-secondary small">/ {{-- {{ $paquete->duracion }} --}} periodo</span>
                                    </div>

                                    {{-- Descripción del paquete: {{ $paquete->descripcion }} --}}
                                    <p class="text-secondary small mb-4">
                                        Descripción breve del servicio de recolección, clasificación y manejo de materiales reciclables incluidos en este plan.
                                    </p>

                                    {{-- Materiales asociados (relación belongsToMany):
                                    <div class="mb-4 flex-grow-1">
                                        <div class="small fw-semibold text-dark mb-2">Materiales incluidos:</div>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($paquete->materiales as $material)
                                                <span class="badge rounded-pill text-bg-white border text-secondary">
                                                    {{ $material->nombre }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                    --}}
                                    <div class="mb-4 flex-grow-1">
                                        <div class="small fw-semibold text-dark mb-2">Materiales incluidos:</div>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge rounded-pill text-bg-white border text-secondary">Cartón</span>
                                            <span class="badge rounded-pill text-bg-white border text-secondary">Papel</span>
                                            <span class="badge rounded-pill text-bg-white border text-secondary">Plástico</span>
                                        </div>
                                    </div>

                                    <div class="d-grid">
                                        <button type="button"
                                                class="btn btn-outline-success rounded-pill fw-semibold"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalSolicitudCicloDEC">
                                            Solicitar paquete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        {{-- 6. GALERÍA (alineado con sitios/galeria.blade.php) --}}
        <section id="galeria" class="py-5 bg-light border-top">
            <div id="contenedorGaleriaCicloDEC" class="container">

                <div id="encabezadoGaleriaCicloDEC" class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Nuestro trabajo en acción</span>
                        <h2 class="fw-bold mb-3">Galería de operaciones</h2>
                        <p class="text-secondary mb-0">
                            Registro visual de nuestras jornadas de recolección, clasificación de materiales, transporte y procesamiento en CicloDEC.
                        </p>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                            <img src="{{ asset('image-1-landing.avif') }}"
                                 class="card-img-top object-fit-cover"
                                 style="height: 240px;"
                                 alt="Jornada de recolección de materiales reciclables">
                            <div class="card-body p-4">
                                <span class="badge text-bg-light border text-success mb-2">Recolección</span>
                                <h3 class="h5 fw-bold mb-2">Retiro programado en ruta</h3>
                                <p class="text-secondary small mb-0">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Recolección ordenada en puntos residenciales y comerciales.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                            <img src="{{ asset('image-2-landing.avif') }}"
                                 class="card-img-top object-fit-cover"
                                 style="height: 240px;"
                                 alt="Clasificación de materiales reciclables">
                            <div class="card-body p-4">
                                <span class="badge text-bg-light border text-success mb-2">Clasificación</span>
                                <h3 class="h5 fw-bold mb-2">Separación por categoría</h3>
                                <p class="text-secondary small mb-0">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Inspección y clasificación técnica de plásticos, cartón, papel y metales.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                            <img src="{{ asset('image-3-landing.avif') }}"
                                 class="card-img-top object-fit-cover"
                                 style="height: 240px;"
                                 alt="Gestión integral y transporte de reciclaje">
                            <div class="card-body p-4">
                                <span class="badge text-bg-light border text-success mb-2">Gestión integral</span>
                                <h3 class="h5 fw-bold mb-2">Acondicionamiento y traslado</h3>
                                <p class="text-secondary small mb-0">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Preparación de lotes recuperados para su reincorporación industrial.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- 7. CONTACTO (alineado con sitios/contacto.blade.php) --}}
        <section id="contacto" class="py-5 bg-white border-top">
            <div id="contenedorContactoCicloDEC" class="container">

                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <span class="badge text-bg-success rounded-pill px-3 py-2 mb-2">Estamos para atenderte</span>
                        <h2 class="fw-bold mb-3">Contáctanos</h2>
                        <p class="text-secondary mb-0">
                            Escríbenos para resolver dudas sobre materiales aceptados, paquetes comerciales o programar una operación de recolección.
                        </p>
                    </div>
                </div>

                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-light p-4">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h5 fw-bold mb-3">Información de atención</h3>
                                    <ul class="list-unstyled d-grid gap-3 small mb-4">
                                        <li class="p-3 bg-white rounded-3">
                                            <div class="fw-bold text-dark mb-1">Correo electrónico</div>
                                            <div class="text-secondary">contacto@ciclodec.com</div>
                                        </li>
                                        <li class="p-3 bg-white rounded-3">
                                            <div class="fw-bold text-dark mb-1">Teléfono / WhatsApp</div>
                                            <div class="text-secondary">+504 0000-0000</div>
                                        </li>
                                        <li class="p-3 bg-white rounded-3">
                                            <div class="fw-bold text-dark mb-1">Horario de atención</div>
                                            <div class="text-secondary">Lunes a Sábado · 7:30 a.m. - 5:00 p.m.</div>
                                        </li>
                                        <li class="p-3 bg-white rounded-3">
                                            <div class="fw-bold text-dark mb-1">Ubicación / Centro de acopio</div>
                                            <div class="text-secondary">Dirección provisional de recepción y oficinas</div>
                                        </li>
                                    </ul>
                                </div>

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

                    <div class="col-lg-7">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-light p-4">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-1">Envíanos un mensaje</h3>
                                <p class="text-secondary small mb-4">
                                    Completa los datos y te responderemos a la brevedad posible.
                                </p>

                                <form id="formularioContactoCicloDEC" action="#" method="POST">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="nombreContactoCicloDEC" class="form-label fw-semibold small">Nombre completo o empresa</label>
                                            <input type="text" id="nombreContactoCicloDEC" name="nombre" class="form-control bg-white" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="telefonoContactoCicloDEC" class="form-label fw-semibold small">Teléfono o WhatsApp</label>
                                            <input type="tel" id="telefonoContactoCicloDEC" name="telefono" class="form-control bg-white" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="correoContactoCicloDEC" class="form-label fw-semibold small">Correo electrónico</label>
                                            <input type="email" id="correoContactoCicloDEC" name="correo" class="form-control bg-white" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="asuntoContactoCicloDEC" class="form-label fw-semibold small">Motivo de consulta</label>
                                            <select id="asuntoContactoCicloDEC" name="asunto" class="form-select bg-white" required>
                                                <option value="" selected disabled>Selecciona una opción...</option>
                                                <option value="recoleccion">Programar recolección</option>
                                                <option value="paquetes">Información sobre paquetes</option>
                                                <option value="materiales">Consulta sobre materiales y tarifas</option>
                                                <option value="otro">Consulta general</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label for="mensajeContactoCicloDEC" class="form-label fw-semibold small">Mensaje</label>
                                            <textarea id="mensajeContactoCicloDEC" name="mensaje" class="form-control bg-white" rows="4" required></textarea>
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

    </main>

    {{-- PIE DE PÁGINA (alineado con layouts/publico.blade.php) --}}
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
                        class="btn btn-success btn-sm rounded-pill px-4 fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                        Solicitar recolección
                    </button>
                </div>

                <div id="bloqueEnlacesPieCicloDEC" class="col-6 col-lg-3">
                    <h3 class="h6 fw-bold mb-3">Explorar</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="#heroInicioCicloDEC" class="text-secondary text-decoration-none">Inicio</a></li>
                        <li><a href="#nosotros" class="text-secondary text-decoration-none">Nosotros</a></li>
                        <li><a href="#servicios" class="text-secondary text-decoration-none">Servicios</a></li>
                        <li><a href="#materiales" class="text-secondary text-decoration-none">Materiales</a></li>
                        <li><a href="#paquetes" class="text-secondary text-decoration-none">Paquetes</a></li>
                        <li><a href="#galeria" class="text-secondary text-decoration-none">Galería</a></li>
                        <li><a href="#contacto" class="text-secondary text-decoration-none">Contacto</a></li>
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
                        <a id="redFacebookCicloDEC" href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                            class="btn btn-outline-dark btn-sm rounded-pill px-3">Facebook</a>
                        <a id="redInstagramCicloDEC" href="https://instagram.com" target="_blank" rel="noopener noreferrer"
                            class="btn btn-outline-dark btn-sm rounded-pill px-3">Instagram</a>
                        <a id="redWhatsAppCicloDEC" href="https://whatsapp.com" target="_blank" rel="noopener noreferrer"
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

    {{-- MODAL DE SOLICITUD (alineado con layouts/publico.blade.php) --}}
    <div class="modal fade" id="modalSolicitudCicloDEC" tabindex="-1"
        aria-labelledby="tituloModalSolicitudCicloDEC" aria-hidden="true">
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
                                <label for="tipoSolicitudCicloDEC" class="form-label fw-semibold small">Tipo de solicitud</label>
                                <select id="tipoSolicitudCicloDEC" name="tipo_solicitud" class="form-select" required>
                                    <option value="" selected disabled>Selecciona una opción...</option>
                                    <option value="recoleccion_puntual">Solicitar recolección puntual</option>
                                    <option value="paquete_comercial">Contratar paquete comercial</option>
                                    <option value="informacion_general">Solicitar información o cotización</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="paqueteInteresCicloDEC" class="form-label fw-semibold small">Plan o modalidad</label>
                                <select id="paqueteInteresCicloDEC" name="paquete_interes" class="form-select">
                                    <option value="reciclaje-residencial">Reciclaje residencial</option>
                                    <option value="comercio-sostenible">Comercio sostenible</option>
                                    <option value="oficina-ecologica">Oficina ecológica</option>
                                    <option value="empresa-responsable">Empresa responsable</option>
                                    <option value="gestion-integral">Gestión integral</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="nombreClienteCicloDEC" class="form-label fw-semibold small">Nombre completo o empresa</label>
                                <input type="text" id="nombreClienteCicloDEC" name="nombre_cliente" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="telefonoClienteCicloDEC" class="form-label fw-semibold small">Teléfono o WhatsApp</label>
                                <input type="tel" id="telefonoClienteCicloDEC" name="telefono_cliente" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="correoClienteCicloDEC" class="form-label fw-semibold small">Correo electrónico</label>
                                <input type="email" id="correoClienteCicloDEC" name="correo_cliente" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="fechaRetiroCicloDEC" class="form-label fw-semibold small">Fecha preferida</label>
                                <input type="date" id="fechaRetiroCicloDEC" name="fecha_retiro" class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="direccionRetiroCicloDEC" class="form-label fw-semibold small">Dirección de recolección</label>
                                <input type="text" id="direccionRetiroCicloDEC" name="direccion_retiro" class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="observacionesSolicitudCicloDEC" class="form-label fw-semibold small">Detalles adicionales</label>
                                <textarea id="observacionesSolicitudCicloDEC" name="observaciones" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="aceptarContactoCicloDEC" required>
                                    <label class="form-check-label text-secondary small" for="aceptarContactoCicloDEC">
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