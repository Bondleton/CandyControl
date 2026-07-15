@extends('layouts.landing')
@section('title', 'CandyControl - Sistema de Gestión para Dulcerías')

@section('content')

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-candy fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div class="d-flex align-items-center justify-content-center rounded-3"
                    style="width: 45px; height: 45px; background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));">
                    <i class="fas fa-candy-cane text-white fa-lg"></i>
                </div>
                <div>
                    <span class="font-sweet h4 mb-0" style="color: var(--candy-pink);">CandyControl</span>
                    <br>
                    <small class="text-warning fw-bold" style="font-size: 0.55rem; letter-spacing: 0.15em;">SISTEMA
                        CONFITERO</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#features">Características</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#stats">Estadísticas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#pricing">Planes</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="{{ route('login') }}" class="btn btn-candy-outline btn-sm px-4">
                            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="{{ route('register') }}" class="btn btn-candy-primary btn-sm px-4">
                            <i class="fas fa-store-alt me-1"></i>Comenzar Gratis
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center position-relative" style="padding-top: 100px;">
        <div class="container position-relative z-1 py-5">
            <div class="row align-items-center">
                <!-- Texto -->
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-duration="1000">
                    <div class="badge bg-warning text-dark px-3 py-2 mb-3 rounded-pill fw-bold">
                        <i class="fas fa-star me-1"></i> ¡NUEVO! Inteligencia Artificial Integrada
                    </div>

                    <h1 class="font-sweet display-3 mb-4" style="color: var(--candy-pink); line-height: 1.2;">
                        Gestiona tu Dulcería
                        <span
                            style="background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            de forma inteligente
                        </span>
                    </h1>

                    <p class="lead text-muted mb-4">
                        El primer sistema de punto de venta para dulcerías con planificador de eventos
                        impulsado por IA. Controla inventarios, ventas y sorprende a tus clientes.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <a href="{{ route('register') }}" class="btn btn-candy-primary btn-lg">
                            <i class="fas fa-rocket me-2"></i>Crear Mi Dulcería
                        </a>
                        <a href="#features" class="btn btn-outline-secondary btn-lg rounded-4">
                            <i class="fas fa-play me-2"></i>Ver Funciones
                        </a>
                    </div>

                    <!-- Mini estadísticas -->
                    <div class="d-flex gap-4">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success"></i>
                                <span class="fw-bold">Control de Inventario</span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success"></i>
                                <span class="fw-bold">POS Integrado</span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success"></i>
                                <span class="fw-bold">Planificador IA</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Imagen/Ilustración -->
                <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-duration="1000">
                    <div class="position-relative d-inline-block">
                        <!-- Círculo decorativo -->
                        <div class="position-absolute top-50 start-50 translate-middle candy-spin"
                            style="width: 400px; height: 400px; border-radius: 50%;
                                border: 3px dashed rgba(244, 63, 94, 0.2);">
                        </div>

                        <!-- Dashboard preview -->
                        <div class="position-relative bg-white rounded-4 shadow-lg p-4"
                            style="border: 2px solid rgba(251, 182, 206, 0.3);">
                            <div class="d-flex align-items-center gap-2 mb-3 p-2 bg-light rounded-3">
                                <div class="rounded-circle" style="width: 10px; height: 10px; background: #F43F5E;"></div>
                                <div class="rounded-circle" style="width: 10px; height: 10px; background: #F59E0B;"></div>
                                <div class="rounded-circle" style="width: 10px; height: 10px; background: #10B981;"></div>
                                <small class="text-muted ms-2">CandyControl Dashboard</small>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2 rounded-3"
                                        style="background: linear-gradient(135deg, #FCE7F3, #FEF3C7);">
                                        <small class="text-muted">Ventas Hoy</small>
                                        <div class="fw-bold" style="color: var(--candy-pink);">$14,250</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded-3"
                                        style="background: linear-gradient(135deg, #D1FAE5, #DBEAFE);">
                                        <small class="text-muted">Productos</small>
                                        <div class="fw-bold" style="color: var(--candy-mint);">1,234</div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-light rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted fw-bold">Últimas Ventas</small>
                                    <small style="color: var(--candy-pink);">Ver todo →</small>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fas fa-candy-cane" style="color: var(--candy-pink);"></i>
                                    <small>Panditas Ricolino</small>
                                    <small class="ms-auto fw-bold">$45.00</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-cookie" style="color: var(--candy-amber);"></i>
                                    <small>Chocolate Hershey's</small>
                                    <small class="ms-auto fw-bold">$25.00</small>
                                </div>
                            </div>

                            <div class="text-center">
                                <div class="btn btn-candy-primary btn-sm w-100">
                                    <i class="fas fa-robot me-1"></i> Planificar con IA
                                </div>
                            </div>
                        </div>

                        <!-- Emojis flotantes -->
                        <div class="position-absolute top-0 start-0 translate-middle candy-float"
                            style="font-size: 2.5rem;">🍬</div>
                        <div class="position-absolute top-0 end-0 translate-middle candy-float"
                            style="font-size: 2.5rem; animation-delay: 2s;">🍭</div>
                        <div class="position-absolute bottom-0 start-0 translate-middle candy-float"
                            style="font-size: 2.5rem; animation-delay: 4s;">🍫</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave decorativo -->
        <div class="position-absolute bottom-0 start-0 w-100">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#ffffff" fill-opacity="1"
                    d="M0,160L48,176C96,192,192,224,288,224C384,224,480,192,576,186.7C672,181,768,203,864,213.3C960,224,1056,224,1152,208C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                </path>
            </svg>
        </div>
    </section>

    <!-- Características -->
    <section id="features" class="py-5" style="background: white;">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-3">
                    <i class="fas fa-magic me-1"></i> FUNCIONES PRINCIPALES
                </span>
                <h2 class="font-sweet display-4 mb-3" style="color: var(--candy-pink);">
                    Todo lo que necesitas para tu Dulcería
                </h2>
                <p class="lead text-muted">
                    Herramientas diseñadas específicamente para negocios de dulces y confitería
                </p>
            </div>

            <div class="row g-4">
                <!-- Dashboard -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon mb-3"
                            style="background: linear-gradient(135deg, #FCE7F3, #FEF3C7); color: var(--candy-pink);">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4 class="font-sweet mb-2">Dashboard Inteligente</h4>
                        <p class="text-muted small">
                            Visualiza ventas, productos más vendidos y alertas de stock en tiempo real.
                        </p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="fas fa-check text-success me-2"></i>Gráficos interactivos</li>
                            <li><i class="fas fa-check text-success me-2"></i>Alertas automáticas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Exportación de reportes</li>
                        </ul>
                    </div>
                </div>

                <!-- POS -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon mb-3"
                            style="background: linear-gradient(135deg, #D1FAE5, #DBEAFE); color: var(--candy-mint);">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <h4 class="font-sweet mb-2">Punto de Venta (POS)</h4>
                        <p class="text-muted small">
                            Sistema de cobro rápido con lector de código de barras y múltiples métodos de pago.
                        </p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="fas fa-check text-success me-2"></i>Ticket digital</li>
                            <li><i class="fas fa-check text-success me-2"></i>Pagos mixtos</li>
                            <li><i class="fas fa-check text-success me-2"></i>Historial de ventas</li>
                        </ul>
                    </div>
                </div>

                <!-- Inventario -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon mb-3"
                            style="background: linear-gradient(135deg, #EDE9FE, #FCE7F3); color: var(--candy-purple);">
                            <i class="fas fa-boxes-stacked"></i>
                        </div>
                        <h4 class="font-sweet mb-2">Control de Inventario</h4>
                        <p class="text-muted small">
                            Gestiona stock, lotes y fechas de caducidad para evitar pérdidas.
                        </p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="fas fa-check text-success me-2"></i>Alertas de stock bajo</li>
                            <li><i class="fas fa-check text-success me-2"></i>Control de lotes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Inventario perpetuo</li>
                        </ul>
                    </div>
                </div>

                <!-- Planificador IA -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon mb-3"
                            style="background: linear-gradient(135deg, #FEF3C7, #FCE7F3); color: var(--candy-amber);">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h4 class="font-sweet mb-2">Planificador IA</h4>
                        <p class="text-muted small">
                            Calcula automáticamente los dulces necesarios para eventos y fiestas.
                        </p>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="fas fa-check text-success me-2"></i>Presupuestos automáticos</li>
                            <li><i class="fas fa-check text-success me-2"></i>Sugerencias inteligentes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Ahorro garantizado</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Estadísticas -->
    <section id="stats" class="py-5" style="background: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 100%);">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <span class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-3">
                        <i class="fas fa-chart-line me-1"></i> CRECIMIENTO
                    </span>
                    <h2 class="font-sweet display-4 mb-4" style="color: var(--candy-pink);">
                        Dulcerías que confían en nosotros
                    </h2>
                    <p class="lead text-muted mb-4">
                        Únete a cientos de negocios que ya optimizan sus operaciones con CandyControl.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('register') }}" class="btn btn-candy-primary">
                            <i class="fas fa-store-alt me-2"></i>Unirme Ahora
                        </a>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                                <div class="stat-number">500+</div>
                                <p class="text-muted small mb-0 fw-bold">Dulcerías Activas</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                                <div class="stat-number">50k</div>
                                <p class="text-muted small mb-0 fw-bold">Ventas Diarias</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                                <div class="stat-number">99.9%</div>
                                <p class="text-muted small mb-0 fw-bold">Disponibilidad</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-4 p-4 text-center shadow-sm">
                                <div class="stat-number">24/7</div>
                                <p class="text-muted small mb-0 fw-bold">Soporte Técnico</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Planes -->
    <section id="pricing" class="py-5" style="background: white;">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-3">
                    <i class="fas fa-tag me-1"></i> PLANES
                </span>
                <h2 class="font-sweet display-4 mb-3" style="color: var(--candy-pink);">
                    Planes para cada Dulcería
                </h2>
                <p class="lead text-muted">
                    Desde pequeños negocios hasta grandes cadenas de confitería
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Plan Básico -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pricing-card text-center">
                        <h4 class="font-sweet mb-2">🍬 Básico</h4>
                        <p class="text-muted small">Para dulcerías pequeñas</p>
                        <div class="my-4">
                            <span class="stat-number">$0</span>
                            <span class="text-muted">/mes</span>
                        </div>
                        <ul class="list-unstyled text-muted small mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Hasta 500 productos</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>1 sucursal</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>POS básico</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Dashboard simple</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>5 reportes/mes</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-candy-outline w-100">
                            Comenzar Gratis
                        </a>
                    </div>
                </div>

                <!-- Plan Profesional -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pricing-card popular text-center">
                        <div class="badge-popular">
                            <i class="fas fa-star me-1"></i> MÁS POPULAR
                        </div>
                        <h4 class="font-sweet mb-2">🍫 Profesional</h4>
                        <p class="text-muted small">Para dulcerías en crecimiento</p>
                        <div class="my-4">
                            <span class="stat-number">$499</span>
                            <span class="text-muted">/mes</span>
                        </div>
                        <ul class="list-unstyled text-muted small mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Productos ilimitados</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Hasta 3 sucursales</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>POS avanzado</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Planificador IA</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reportes ilimitados</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-candy-primary w-100">
                            <i class="fas fa-rocket me-2"></i>Elegir Profesional
                        </a>
                    </div>
                </div>

                <!-- Plan Empresarial -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pricing-card text-center">
                        <h4 class="font-sweet mb-2">🏢 Empresarial</h4>
                        <p class="text-muted small">Para cadenas de dulcerías</p>
                        <div class="my-4">
                            <span class="stat-number">$999</span>
                            <span class="text-muted">/mes</span>
                        </div>
                        <ul class="list-unstyled text-muted small mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Todo lo profesional</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Sucursales ilimitadas</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>API personalizada</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Soporte prioritario 24/7</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Capacitación incluida</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-candy-outline w-100">
                            Contactar Ventas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="py-5" style="background: linear-gradient(135deg, #1F2937 0%, #111827 100%);">
        <div class="container py-5 text-center" data-aos="fade-up">
            <div class="mb-4" style="font-size: 4rem;">
                🍬🚀🍫
            </div>
            <h2 class="font-sweet display-4 text-white mb-4">
                ¿Listo para Endulzar tu Negocio?
            </h2>
            <p class="lead text-white mb-4">
                Únete hoy y descubre por qué somos el sistema favorito de las dulcerías.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-candy-primary btn-lg">
                    <i class="fas fa-store-alt me-2"></i>Crear Mi Dulcería Gratis
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg rounded-4">
                    <i class="fas fa-sign-in-alt me-2"></i>Ya tengo cuenta
                </a>
            </div>
            <p class="text-white small mt-3">
                <i class="fas fa-shield-alt me-1"></i> Sin tarjeta de crédito • Cancelación fácil • Soporte 24/7
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-candy py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3"
                            style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));">
                            <i class="fas fa-candy-cane text-white"></i>
                        </div>
                        <span class="font-sweet h4 text-white mb-0">CandyControl</span>
                    </div>
                    <p class="text-white small">
                        El sistema de gestión más dulce para tu negocio de confitería.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"
                            style="width: 35px; height: 35px;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"
                            style="width: 35px; height: 35px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"
                            style="width: 35px; height: 35px;">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="font-sweet text-white mb-3">Producto</h6>
                    <ul class="list-unstyled small text-white">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Características</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Precios</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Actualizaciones</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">API</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="font-sweet text-white mb-3">Soporte</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Centro de Ayuda</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Documentación</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Tutoriales</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Contacto</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="font-sweet text-white mb-3">Legal</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Privacidad</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Términos</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Cookies</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="font-sweet text-white mb-3">Contacto</h6>
                    <ul class="list-unstyled small text-white">
                        <li class="mb-2"><i class="fas fa-envelope me-1"></i> info@candycontrol.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-1"></i> +52 55 1234 5678</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-1"></i> CDMX, México</li>
                    </ul>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

            <div class="text-center">
                <p class="text-white small mb-0">
                    © 2024 CandyControl. Todos los derechos reservados.
                    {{-- <i class="fas fa-heart mx-1" style="color: var(--candy-pink);"></i>
                    Hecho con dulzura en México 🇲🇽 --}}
                </p>
            </div>
        </div>
    </footer>

@endsection
