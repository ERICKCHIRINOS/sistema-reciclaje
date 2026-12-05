@extends('layouts.publico')

@section('titulo', 'CicloDEC - Gestión integral de reciclaje')

@section('contenido')
    {{-- 1. INICIO (Hero + Carrusel) --}}
    <header id="inicio" class="py-5 bg-white border-bottom">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">
                        Economía circular en acción
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Transformamos tus residuos reciclables en impacto positivo
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Recolección programada, clasificación técnica, almacenamiento, procesamiento y comercialización
                        responsable para hogares, comercios y empresas.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button" class="btn btn-success btn-lg rounded-pill px-4 fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                            Solicitar recolección
                        </button>
                        <a href="{{ route('sitios.paquetes.index') }}"
                            class="btn btn-outline-success btn-lg rounded-pill px-4 fw-semibold">
                            Ver paquetes
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div id="carruselHeroCicloDEC" class="carousel slide shadow-sm rounded-4 overflow-hidden"
                        data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carruselHeroCicloDEC" data-bs-slide-to="0"
                                class="active" aria-current="true" aria-label="Diapositiva 1"></button>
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
                                    <p class="small mb-2">Plásticos, cartón, metales y vidrio gestionados de forma ordenada.
                                    </p>
                                    <a href="{{ route('sitios.materiales') }}"
                                        class="btn btn-light btn-sm rounded-pill px-3">Ver materiales</a>
                                </div>
                            </div>

                            <div class="carousel-item" data-bs-interval="4000">
                                <img src="{{ asset('imagenesgaleria/image-3-landing.avif') }}" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="Planes y paquetes comerciales de CicloDEC">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 p-3">
                                    <h2 class="h5 fw-bold mb-1">Soluciones para hogares y empresas</h2>
                                    <p class="small mb-2">Conoce nuestros paquetes y programa tu recolección en pocos pasos.
                                    </p>
                                    <a href="{{ route('sitios.paquetes.index') }}"
                                        class="btn btn-success btn-sm rounded-pill px-3">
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

    {{-- 2. NOSOTROS --}}
    <section id="nosotros" class="py-5 bg-light border-bottom">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Nuestra identidad</span>
                    <h2 class="display-6 fw-bold mb-3">Sobre CicloDEC</h2>
                    <p class="lead text-secondary mb-0">
                        Somos una iniciativa dedicada a la gestión integral de materiales reciclables, impulsando la
                        economía circular y el aprovechamiento responsable de residuos.
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="text-uppercase small fw-semibold text-success">Quiénes somos</span>
                        <h3 class="h3 fw-bold mt-1 mb-3">Comprometidos con una gestión clara y trazable</h3>
                        <p class="text-secondary mb-3">
                            En CicloDEC conectamos hogares, comercios y empresas con procesos ordenados de recolección,
                            clasificación, transporte y procesamiento de materiales reciclables.
                        </p>
                        <p class="text-secondary mb-0">
                            Trabajamos con transparencia en el pesaje de cada operación y un compromiso real con el
                            impacto ambiental junto a clientes y aliados locales.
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

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body">
                            <span class="badge text-bg-success rounded-pill px-3 py-1 mb-3">Misión</span>
                            <h3 class="h4 fw-bold mb-3">Nuestro propósito diario</h3>
                            <p class="text-secondary mb-0">
                                Brindar soluciones eficientes y confiables de recolección, clasificación y gestión integral
                                de materiales reciclables, facilitando la participación activa de hogares, comercios e
                                instituciones.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-4">
                        <div class="card-body">
                            <span class="badge text-bg-light border text-success rounded-pill px-3 py-1 mb-3">Visión</span>
                            <h3 class="h4 fw-bold mb-3">Hacia dónde vamos</h3>
                            <p class="text-secondary mb-0">
                                Consolidarnos como un referente regional en economía circular y recuperación de residuos,
                                destacando por nuestra trazabilidad operativa, calidad de servicio e impacto sostenible.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                        <div class="card-body">
                            <h3 class="h5 fw-bold mb-2">Trazabilidad y orden</h3>
                            <p class="text-secondary small mb-0">
                                Control claro por operación, material clasificado y registro transparente de cantidades
                                gestionadas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                        <div class="card-body">
                            <h3 class="h5 fw-bold mb-2">Responsabilidad ambiental</h3>
                            <p class="text-secondary small mb-0">
                                Reducción de desechos en vertederos mediante la reincorporación efectiva de materiales a
                                cadenas productivas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white p-3">
                        <div class="card-body">
                            <h3 class="h5 fw-bold mb-2">Puntualidad y cercanía</h3>
                            <p class="text-secondary small mb-0">
                                Atención adaptada a los horarios y volúmenes de cada cliente residencial, comercial o
                                empresarial.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. SERVICIOS --}}
    <section id="servicios" class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Operaciones de reciclaje</span>
                    <h2 class="display-6 fw-bold mb-3">Nuestros servicios</h2>
                    <p class="lead text-secondary mb-0">
                        Conoce los tipos de operación que realizamos para hogares, comercios, oficinas y empresas.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center mb-5">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-white border text-success align-self-start mb-3">01 ·
                                Operación</span>
                            <h3 class="h4 fw-bold mb-2">Recolección</h3>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Retiro programado o puntual de materiales reciclables directamente en la ubicación del
                                cliente.
                            </p>
                            <a href="{{ route('sitios.paquetes.index') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Ver paquetes disponibles →
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-white border text-success align-self-start mb-3">02 ·
                                Operación</span>
                            <h3 class="h4 fw-bold mb-2">Clasificación</h3>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Separación y categorización técnica de materiales reciclables según su tipo y estado.
                            </p>
                            <a href="{{ route('sitios.materiales') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Ver materiales aceptados →
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-white border text-success align-self-start mb-3">03 ·
                                Operación</span>
                            <h3 class="h4 fw-bold mb-2">Transporte</h3>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Traslado seguro y coordinado de los lotes de materiales desde el punto de origen hasta
                                nuestra planta.
                            </p>
                            <button type="button"
                                class="btn btn-link text-success fw-semibold small text-decoration-none p-0 text-start"
                                data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar operación →
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-white border text-success align-self-start mb-3">04 ·
                                Operación</span>
                            <h3 class="h4 fw-bold mb-2">Procesamiento</h3>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Acondicionamiento, compactación y preparación técnica de los materiales recuperados.
                            </p>
                            <a href="{{ route('sitios.materiales') }}"
                                class="text-success fw-semibold small text-decoration-none">
                                Consultar tarifas de referencia →
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-light">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-white border text-success align-self-start mb-3">05 · Operación
                                completa</span>
                            <h3 class="h4 fw-bold mb-2">Gestión integral</h3>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Cobertura completa de recolección, clasificación, transporte y procesamiento de materiales.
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

            <div class="card border-0 shadow-sm rounded-4 bg-light p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="h3 fw-bold mb-2">¿Listo para programar una operación de reciclaje?</h3>
                        <p class="text-secondary mb-0">
                            Puedes solicitar materiales individuales, contratar un paquete comercial o combinar ambos
                            esquemas según tus necesidades.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                            Solicitar servicio
                        </button>
                        <a href="{{ route('sitios.paquetes.index') }}"
                            class="btn btn-outline-secondary rounded-pill px-4">
                            Ver paquetes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. GALERÍA --}}
    <section id="galeria" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3">Nuestro trabajo en acción</span>
                    <h2 class="display-6 fw-bold mb-3">Galería de operaciones</h2>
                    <p class="lead text-secondary mb-0">
                        Registro visual de nuestras jornadas de recolección, clasificación de materiales, transporte y
                        procesamiento en CicloDEC.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('imagenesgaleria/image-1-landing.avif') }}" class="card-img-top object-fit-cover"
                            style="height: 240px;" alt="Jornada de recolección de materiales reciclables">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Recolección</span>
                            <h3 class="h5 fw-bold mb-2">Retiro programado en ruta</h3>
                            <p class="text-secondary small mb-0">
                                Recolección ordenada y puntual en puntos residenciales, comerciales y empresariales.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('imagenesgaleria/image-2-landing.avif') }}" class="card-img-top object-fit-cover"
                            style="height: 240px;" alt="Clasificación de materiales reciclables">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Clasificación</span>
                            <h3 class="h5 fw-bold mb-2">Separación por categoría</h3>
                            <p class="text-secondary small mb-0">
                                Inspección y clasificación técnica de plásticos, cartón, papel, vidrio y metales.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <img src="{{ asset('imagenesgaleria/image-3-landing.avif') }}" class="card-img-top object-fit-cover"
                            style="height: 240px;" alt="Gestión integral y transporte de reciclaje">
                        <div class="card-body p-4">
                            <span class="badge text-bg-light border text-success mb-2">Gestión integral</span>
                            <h3 class="h5 fw-bold mb-2">Acondicionamiento y traslado</h3>
                            <p class="text-secondary small mb-0">
                                Preparación de lotes recuperados para su reincorporación responsable a la industria.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-lg-5 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <h3 class="h3 fw-bold mb-2">¿Quieres sumar tu hogar o negocio?</h3>
                        <p class="text-secondary mb-4">
                            Programa una recolección o consulta nuestros paquetes y tarifas actualizadas de materiales.
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#modalSolicitudCicloDEC">
                                Solicitar recolección
                            </button>
                            <a href="{{ route('sitios.materiales') }}"
                                class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                                Ver materiales
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const secciones = document.querySelectorAll('#inicio, #nosotros, #servicios, #galeria');
            const enlaces = document.querySelectorAll('#barraNavegacionPublicaCicloDEC a[data-seccion]');

            function marcarActivo(idActivo) {
                enlaces.forEach((enlace) => {
                    const esActual = enlace.dataset.seccion === idActivo;
                    enlace.classList.toggle('active', esActual);
                    enlace.classList.toggle('fw-semibold', esActual);
                    enlace.classList.toggle('text-success', esActual);
                });
            }

            function actualizarAlHacerScroll() {
                let actual = 'inicio';
                const posicion = window.scrollY + 140;

                secciones.forEach((sec) => {
                    if (posicion >= sec.offsetTop) {
                        actual = sec.id;
                    }
                });

                marcarActivo(actual);
            }

            window.addEventListener('scroll', actualizarAlHacerScroll, {
                passive: true
            });
            actualizarAlHacerScroll();
        });
    </script>
@endpush
