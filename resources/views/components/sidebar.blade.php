<aside class="sidebar" id="sidebar">

    <!-- Header -->
    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-3">
            <div class="sidebar-logo">
                <i class="fas fa-candy-cane"></i>
            </div>
            <div>
                <h1 class="font-sweet h5 mb-0 sidebar-title">CandyControl</h1>
                <span class="badge sidebar-badge px-2 py-0.5 mt-1">SISTEMA CONFITERO</span>
            </div>
        </div>
    </div>

    <!-- Navegación -->
    <nav class="sidebar-nav">

        <!-- Sección Principal -->
        <div class="nav-section-title">
            <i class="fas fa-star me-1" style="color: var(--candy-amber);"></i> Principal
        </div>

        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.index') ? 'active' : '' }}">
            <i class="fas fa-cash-register"></i>
            <span>Punto de Venta</span>
        </a>

        <!-- Sección Gestión -->
        <div class="nav-section-title">
            <i class="fas fa-box me-1" style="color: var(--candy-mint);"></i> Gestión
        </div>

        <a href="#" class="nav-item">
            <i class="fas fa-boxes-stacked"></i>
            <span>Inventario</span>
            <span class="nav-badge">3</span>
        </a>

        <a href="#" class="nav-item">
            <i class="fas fa-tags"></i>
            <span>Categorías</span>
        </a>

        <a href="#" class="nav-item">
            <i class="fas fa-box-archive"></i>
            <span>Lotes</span>
        </a>

        <!-- Sección Herramientas -->
        <div class="nav-section-title">
            <i class="fas fa-magic me-1" style="color: var(--candy-purple);"></i> Herramientas
        </div>

        <a href="#" class="nav-item">
            <i class="fas fa-robot"></i>
            <span>Planificador IA</span>
            <span class="nav-badge" style="background: var(--candy-purple);">Nuevo</span>
        </a>

        <a href="#" class="nav-item">
            <i class="fas fa-chart-bar"></i>
            <span>Reportes</span>
        </a>

        <a href="#" class="nav-item">
            <i class="fas fa-file-invoice"></i>
            <span>Facturación</span>
        </a>

        <!-- Sección Configuración -->
        <div class="nav-section-title">
            <i class="fas fa-cog me-1" style="color: var(--text-light);"></i> Configuración
        </div>

        <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fas fa-user-gear"></i>
            <span>Mi Perfil</span>
        </a>

        <a href="#" class="nav-item">
            <i class="fas fa-store"></i>
            <span>Sucursal</span>
        </a>

    </nav>

    <!-- Footer - Usuario -->
    <div class="sidebar-footer">
        <div class="user-card d-flex align-items-center gap-3">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="flex-grow-1 min-w-0">
                <p class="small fw-bold mb-0 text-candy-primary text-truncate">
                    {{ auth()->user()->name }}
                </p>
                <p class="small mb-0" style="color: var(--text-tertiary); font-size: 0.7rem;">
                    {{ auth()->user()->role ?? 'Admin' }}
                </p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-logout" title="Cerrar sesión" data-bs-toggle="tooltip"
                    data-bs-placement="top">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

</aside>
