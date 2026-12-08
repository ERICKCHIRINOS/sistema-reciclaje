{{-- Fila 3: Top 5 Clientes y Últimas 5 Operaciones --}}
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">5. Top 5 clientes con más operaciones</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Cliente</th>
                            <th class="text-end pe-4">Operaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientes_top as $cli)
                            <tr>
                                <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $cli->nombre }}</div>
                                    <div class="text-secondary small">{{ $cli->nombre_empresa ?? $cli->tipo_cliente }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <span class="badge text-bg-success rounded-pill px-3">{{ $cli->operaciones_count }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary py-3">Sin datos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h2 class="h6 fw-bold mb-0">6. Últimas 5 operaciones registradas</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Operación / Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th class="text-end pe-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($operaciones_recientes as $op)
                            @php
                                $badge = match($op->estado) {
                                    'Pendiente' => 'text-bg-warning',
                                    'Programada' => 'text-bg-info',
                                    'En proceso' => 'text-bg-primary',
                                    'Finalizada' => 'text-bg-success',
                                    default => 'text-bg-danger',
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 text-secondary fw-semibold">{{ $loop->iteration }}</td>
                                <td class="small">
                                    <a href="{{ route('operaciones.show', $op) }}" class="fw-bold text-decoration-none text-dark">
                                        {{ $op->numero_operacion }}
                                    </a>
                                    <div class="text-secondary">{{ $op->cliente->nombre ?? '—' }}</div>
                                </td>
                                <td class="small">{{ $op->fecha_solicitud->format('d/m/Y') }}</td>
                                <td class="fw-semibold small">L {{ number_format($op->presupuesto_total, 2) }}</td>
                                <td class="text-end pe-4">
                                    <span class="badge {{ $badge }} rounded-pill">{{ $op->estado }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">Sin operaciones recientes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>