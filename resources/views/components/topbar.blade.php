<div class="topbar">
    <div class="d-flex justify-content-between align-items-center">

        <!-- Lado Izquierdo -->
        <div class="d-flex align-items-center gap-3">
            <!-- Botón menú móvil -->
            <button class="btn btn-topbar d-md-none" onclick="toggleMobileSidebar()" title="Menú">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Título de la página -->
            <h2 class="font-sweet h4 mb-0 page-title">
                @yield('page-title', 'Dashboard')
            </h2>

            <!-- Estado del sistema -->
            <span class="status-badge d-none d-md-inline-flex align-items-center gap-1">
                <span style="width: 6px; height: 6px; background: #059669; border-radius: 50%;"></span>
                Sistema Local Activo
            </span>
        </div>

        <!-- Lado Derecho -->
        <div class="d-flex align-items-center gap-3">

            <!-- Fecha -->
            <span class="text-candy-tertiary small d-none d-md-inline">
                <i class="far fa-calendar-alt me-1"></i>
                {{ date('d \d\e F, Y') }}
            </span>

            <!-- Notificaciones -->
            <button class="btn btn-topbar position-relative" title="Notificaciones" data-bs-toggle="tooltip"
                data-bs-placement="bottom">
                <i class="fas fa-bell"></i>
                <span class="notification-dot"></span>
            </button>

            <!-- Sucursal -->
            <div class="d-none d-md-inline">
                <span class="badge bg-light text-candy-secondary rounded-pill px-3 py-2">
                    <i class="fas fa-store-alt me-1" style="color: var(--candy-pink);"></i>
                    {{ auth()->user()->sucursal ?? 'Sucursal Central' }}
                </span>
            </div>

            <!-- Usuario (versión móvil) -->
            <div class="d-md-none">
                <div class="user-avatar-sm"
                    style="width: 35px; height: 35px; background: linear-gradient(135deg, var(--bg-pink-light), var(--bg-amber-light)); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: var(--candy-pink); font-weight: 700; font-size: 0.8rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>

        </div>

    </div>
</div>
