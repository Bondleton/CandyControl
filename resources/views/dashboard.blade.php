@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Ventas Hoy -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <p class="stat-label mb-1">Ventas de Hoy</p>
                <h3 class="font-sweet h2 mb-1 stat-value">$14,250</h3>
                <span class="stat-change-positive">
                    <i class="fas fa-arrow-up me-1"></i>12.5%
                </span>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #FCE7F3, #FEF3C7); color: var(--candy-pink);">
                <i class="fas fa-coins"></i>
            </div>
        </div>
    </div>

    <!-- Productos en Inventario -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <p class="stat-label mb-1">Productos</p>
                <h3 class="font-sweet h2 mb-1 stat-value">1,234</h3>
                <span class="text-candy-tertiary small fw-bold">En inventario</span>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #D1FAE5, #DBEAFE); color: var(--candy-mint);">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Alertas de Stock -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <p class="stat-label mb-1">Alertas Stock</p>
                <h3 class="font-sweet h2 mb-1" style="color: #DC2626;">3</h3>
                <span class="stat-change-negative">Requieren atención</span>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #FEE2E2, #FEF3C7); color: #DC2626;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <!-- Tickets Hoy -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <p class="stat-label mb-1">Tickets Hoy</p>
                <h3 class="font-sweet h2 mb-1 stat-value">47</h3>
                <span class="stat-change-positive">
                    <i class="fas fa-arrow-up me-1"></i>8.3%
                </span>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #EDE9FE, #FCE7F3); color: var(--candy-purple);">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico y Productos Populares -->
<div class="row g-4 mb-4">
    <!-- Gráfico de Ventas Semanales -->
    <div class="col-lg-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-sweet h5 mb-0 text-candy-primary">
                    <i class="fas fa-chart-line me-2" style="color: var(--candy-pink);"></i>
                    Ventas de la Semana
                </h5>
                <span class="status-badge">
                    <span style="width: 6px; height: 6px; background: #059669; border-radius: 50%; animation: pulse 2s infinite;"></span>
                    En vivo
                </span>
            </div>

            <div class="chart-container">
                <div class="d-flex align-items-end justify-content-between" style="height: 220px;">
                    @php
                        $dias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
                        $ventas = [45, 60, 85, 50, 95, 100, 70];
                        $hoy = date('N') - 1; // 0=Lun, 6=Dom
                    @endphp

                    @foreach($dias as $index => $dia)
                        <div class="d-flex flex-column align-items-center" style="flex: 1;">
                            <div class="chart-bar {{ $index === $hoy ? 'chart-bar-highlight' : '' }}"
                                 style="width: 35px;
                                        height: {{ $ventas[$index] }}%;
                                        background: {{ $index === $hoy ? 'linear-gradient(180deg, #F43F5E, #FCE7F3)' : 'linear-gradient(180deg, #FCE7F3, #FEF3C7)' }};">
                            </div>
                            <small class="fw-bold mt-2 {{ $index === $hoy ? 'text-candy-pink' : 'text-candy-tertiary' }}"
                                   style="font-size: 0.7rem;">
                                {{ $dia }}
                            </small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Productos Más Vendidos -->
    <div class="col-lg-4">
        <div class="stat-card h-100">
            <h5 class="font-sweet h5 mb-4 text-candy-primary">
                <i class="fas fa-crown me-2" style="color: var(--candy-amber);"></i>
                Más Vendidos
            </h5>

            @php
                $topProductos = [
                    ['nombre' => 'Panditas Ricolino', 'ventas' => 234, 'color' => 'pink'],
                    ['nombre' => 'Chocolate Hershey\'s', 'ventas' => 189, 'color' => 'amber'],
                    ['nombre' => 'Gomitas Ácidas', 'ventas' => 156, 'color' => 'mint'],
                    ['nombre' => 'Paletas Coronado', 'ventas' => 142, 'color' => 'purple'],
                ];
            @endphp

            @foreach($topProductos as $index => $producto)
                <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded-3 bg-light">
                    <div class="d-flex align-items-center justify-content-center rounded-2"
                         style="width: 40px; height: 40px;
                                background: linear-gradient(135deg, var(--bg-{{ $producto['color'] }}-light), white);
                                color: var(--candy-{{ $producto['color'] }});">
                        @if($index === 0)
                            <i class="fas fa-crown"></i>
                        @elseif($index === 1)
                            <i class="fas fa-medal"></i>
                        @else
                            <i class="fas fa-star"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <p class="small fw-bold mb-0 text-candy-primary">{{ $producto['nombre'] }}</p>
                        <small class="text-candy-tertiary">Vendidos: {{ $producto['ventas'] }}</small>
                    </div>
                    <span class="fw-bold text-candy-{{ $producto['color'] }}">#{{ $index + 1 }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Últimas Transacciones -->
<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="font-sweet h5 mb-0 text-candy-primary">
            <i class="fas fa-history me-2" style="color: var(--candy-pink);"></i>
            Últimas Transacciones
        </h5>
        <a href="#" class="btn btn-sm btn-candy-outline">
            <i class="fas fa-eye me-1"></i> Ver Todas
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-candy">
            <thead>
                <tr>
                    <th>Ticket ID</th>
                    <th>Fecha y Hora</th>
                    <th>Productos</th>
                    <th>Método de Pago</th>
                    <th>Atendió</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge badge-ticket">#T-9021</span></td>
                    <td>{{ date('d/m/Y') }} 15:30</td>
                    <td>Panditas, Chocolate</td>
                    <td><span class="badge badge-payment-efectivo">Efectivo</span></td>
                    <td>{{ auth()->user()->name }}</td>
                    <td class="text-end fw-bold">$185.00</td>
                </tr>
                <tr>
                    <td><span class="badge badge-ticket">#T-9020</span></td>
                    <td>{{ date('d/m/Y') }} 14:15</td>
                    <td>Gomitas, Paletas (x3)</td>
                    <td><span class="badge badge-payment-tarjeta">Tarjeta</span></td>
                    <td>{{ auth()->user()->name }}</td>
                    <td class="text-end fw-bold">$420.50</td>
                </tr>
                <tr>
                    <td><span class="badge badge-ticket">#T-9019</span></td>
                    <td>{{ date('d/m/Y') }} 13:00</td>
                    <td>Chocolate, Malvavisco</td>
                    <td><span class="badge badge-payment-efectivo">Efectivo</span></td>
                    <td>{{ auth()->user()->name }}</td>
                    <td class="text-end fw-bold">$95.00</td>
                </tr>
                <tr>
                    <td><span class="badge badge-ticket">#T-9018</span></td>
                    <td>{{ date('d/m/Y') }} 11:45</td>
                    <td>Pulparindo (x5)</td>
                    <td><span class="badge badge-payment-efectivo">Efectivo</span></td>
                    <td>{{ auth()->user()->name }}</td>
                    <td class="text-end fw-bold">$20.00</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    // Actualizar fecha en tiempo real
    function updateDateTime() {
        const now = new Date();
        const options = { day: '2-digit', month: 'long', year: 'numeric' };
        const dateElement = document.querySelector('.topbar .text-candy-tertiary small');
        if (dateElement) {
            dateElement.innerHTML = '<i class="far fa-calendar-alt me-1"></i>' + now.toLocaleDateString('es-MX', options);
        }
    }

    // Actualizar cada minuto
    setInterval(updateDateTime, 60000);
</script>
@endpush

@endsection
