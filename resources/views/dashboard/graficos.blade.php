{{-- Fila 1 de Gráficos: Operaciones por mes e Ingresos por mes --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">1. Operaciones por mes</h2>
            </div>
            <div class="card-body">
                <canvas id="graficaOperacionesMes" height="140"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">2. Ingresos recaudados por mes (L)</h2>
            </div>
            <div class="card-body">
                <canvas id="graficaIngresosMes" height="140"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Fila 2 de Gráficos: Operaciones por estado y Top materiales (kg) --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">3. Operaciones por estado</h2>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="graficaEstados" style="max-height: 260px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">4. Top 5 materiales más gestionados (kg)</h2>
            </div>
            <div class="card-body">
                <canvas id="graficaMaterialesKg" height="140"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const operacionesMes = @json($operaciones_por_mes);
        const ingresosMes = @json($ingresos_por_mes);
        const operacionesEstado = @json($operaciones_por_estado);
        const materialesKg = @json($materiales_top_kg);

        new Chart(document.getElementById('graficaOperacionesMes'), {
            type: 'bar',
            data: {
                labels: operacionesMes.map(item => item.mes),
                datasets: [{
                    label: 'Operaciones',
                    data: operacionesMes.map(item => item.total),
                    backgroundColor: '#198754',
                    borderRadius: 6
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('graficaIngresosMes'), {
            type: 'line',
            data: {
                labels: ingresosMes.map(item => item.mes),
                datasets: [{
                    label: 'Ingresos (L)',
                    data: ingresosMes.map(item => item.total),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.12)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('graficaEstados'), {
            type: 'doughnut',
            data: {
                labels: operacionesEstado.map(item => item.estado),
                datasets: [{
                    data: operacionesEstado.map(item => item.total),
                    backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#198754', '#dc3545']
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('graficaMaterialesKg'), {
            type: 'bar',
            data: {
                labels: materialesKg.map(item => item.nombre),
                datasets: [{
                    label: 'Kilogramos (kg)',
                    data: materialesKg.map(item => item.total_kg),
                    backgroundColor: '#20c997',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    </script>
@endpush