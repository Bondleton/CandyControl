@extends('layouts.auth')
@section('title', 'Registrar Dulcería')

@section('content')
    <div class="row g-0 auth-container">
        <!-- Columna Izquierda: Info del Sistema y Logo -->
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center"
            style="background: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 50%, #FFF5E6 100%);">
            <div class="text-center p-5">

                <!-- Logo Grande -->
                <div class="logo-icon mx-auto mb-4"
                     style="width: 120px; height: 120px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 32px rgba(236, 72, 153, 0.15);">
                    <i class="fas fa-store-alt fa-4x" style="color: var(--candy-pink);"></i>
                </div>

                <h1 class="display-4 fw-bold mb-3" style="color: var(--candy-pink); font-family: 'Lilita One', cursive;">
                    CandyControl
                </h1>

                <div class="mb-4">
                    <span class="badge bg-warning text-dark px-4 py-2" style="font-size: 0.8rem; letter-spacing: 0.15em;">
                        <i class="fas fa-star me-2"></i> NUEVO COMIENZO
                    </span>
                </div>

                <p class="lead mb-4" style="font-size: 1.1rem; color: var(--text-secondary);">
                    Comienza tu aventura en el mundo dulce
                </p>

                <div class="d-flex justify-content-center gap-3 mb-4">
                    <div class="feature-item p-3 bg-white rounded-3 shadow-sm" style="width: 100px;">
                        <i class="fas fa-rocket fa-2x mb-2" style="color: var(--candy-pink);"></i>
                        <p class="mb-0 small fw-bold text-candy-secondary">Rápido</p>
                    </div>
                    <div class="feature-item p-3 bg-white rounded-3 shadow-sm" style="width: 100px;">
                        <i class="fas fa-shield-alt fa-2x mb-2" style="color: var(--candy-pink);"></i>
                        <p class="mb-0 small fw-bold text-candy-secondary">Seguro</p>
                    </div>
                    <div class="feature-item p-3 bg-white rounded-3 shadow-sm" style="width: 100px;">
                        <i class="fas fa-brain fa-2x mb-2" style="color: var(--candy-pink);"></i>
                        <p class="mb-0 small fw-bold text-candy-secondary">Inteligente</p>
                    </div>
                </div>

                <p class="small" style="color: var(--text-tertiary);">
                    <i class="fas fa-candy-cane me-1" style="color: var(--candy-pink);"></i>
                    Endulzando negocios desde 2024
                    <i class="fas fa-lollipop ms-1" style="color: var(--candy-pink);"></i>
                </p>
            </div>
        </div>

        <!-- Columna Derecha: Formulario -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-white">
            <div class="auth-card card shadow-lg p-4 p-md-5 fade-in-up w-100"
                 style="max-width: 480px; border: none; border-radius: 20px;">

                <!-- Botón Volver al Inicio -->
                <div class="mb-3">
                    <a href="{{ route('welcome') }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fas fa-arrow-left me-2"></i>
                        <span class="fw-semibold">Volver al Inicio</span>
                    </a>
                </div>

                <!-- Logo y Encabezado (visible en móvil) -->
                <div class="text-center mb-4 d-lg-none">
                    <div class="logo-icon mx-auto mb-3">
                        <i class="fas fa-store-alt fa-2x"></i>
                    </div>
                    <h1 class="font-sweet h2 mb-1" style="color: var(--candy-pink);">Abrir Dulcería</h1>
                    <p class="badge bg-warning text-dark px-3 py-1 mb-2" style="font-size: 0.7rem; letter-spacing: 0.1em;">
                        <i class="fas fa-star me-1"></i> NUEVO COMIENZO
                    </p>
                </div>

                <!-- Título del formulario -->
                <h4 class="fw-bold mb-1 d-none d-lg-block text-candy-primary">Crea tu cuenta</h4>
                <p class="small mb-4 d-none d-lg-block text-candy-tertiary">Comienza a gestionar tu dulcería</p>

                <!-- Formulario de Registro -->
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Nombre Completo -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-user me-1" style="color: var(--candy-pink);"></i>Nombre Completo
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user-circle text-candy-tertiary small"></i>
                            </span>
                            <input id="name" type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                   placeholder="Don Sugariano">
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nombre de la Dulcería / Sucursal -->
                    <div class="mb-3">
                        <label for="puesto" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-store me-1" style="color: var(--candy-pink);"></i>Nombre de tu Dulcería
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-store-alt text-candy-tertiary small"></i>
                            </span>
                            <input id="puesto" type="text"
                                   class="form-control @error('puesto') is-invalid @enderror"
                                   name="puesto" value="{{ old('puesto') }}"
                                   placeholder="Dulcería Sugariano">
                            @error('puesto')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <small class="text-candy-tertiary" style="font-size: 0.7rem;">
                            <i class="fas fa-info-circle me-1"></i>Este será el nombre de tu sucursal principal
                        </small>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-envelope me-1" style="color: var(--candy-pink);"></i>Correo Electrónico
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-at text-candy-tertiary small"></i>
                            </span>
                            <input id="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="username"
                                   placeholder="contacto@dulceria.com">
                            @error('email')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Teléfono -->
                    <div class="mb-3">
                        <label for="telefono" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-phone me-1" style="color: var(--candy-pink);"></i>Teléfono
                            <span class="text-candy-tertiary">(opcional)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-mobile-alt text-candy-tertiary small"></i>
                            </span>
                            <input id="telefono" type="text"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   name="telefono" value="{{ old('telefono') }}"
                                   placeholder="+52 55 1234 5678">
                            @error('telefono')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-lock me-1" style="color: var(--candy-pink);"></i>Contraseña
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-key text-candy-tertiary small"></i>
                            </span>
                            <input id="password" type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="new-password"
                                   placeholder="Mínimo 8 caracteres">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePassword('password', 'toggleIcon1')"
                                    title="Mostrar/ocultar contraseña">
                                <i class="fas fa-eye small" id="toggleIcon1"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Confirmar Contraseña -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-check-double me-1" style="color: var(--candy-pink);"></i>Confirmar Contraseña
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-shield-alt text-candy-tertiary small"></i>
                            </span>
                            <input id="password_confirmation" type="password"
                                   class="form-control" name="password_confirmation"
                                   required autocomplete="new-password" placeholder="Repite tu contraseña">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePassword('password_confirmation', 'toggleIcon2')"
                                    title="Mostrar/ocultar contraseña">
                                <i class="fas fa-eye small" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Términos y Condiciones -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" required id="terminos">
                        <label class="form-check-label small text-candy-tertiary" for="terminos">
                            Acepto los
                            <a href="#" class="link-candy">Términos y Condiciones</a>
                            y la
                            <a href="#" class="link-candy">Política de Privacidad</a>
                            de CandyControl 🍬
                        </label>
                    </div>

                    <!-- Botón de Registro -->
                    <button type="submit" class="btn btn-candy-primary w-100 mb-3">
                        <i class="fas fa-store-alt me-2"></i>Abrir Mi Dulcería
                    </button>
                </form>

                <!-- Enlace de Login -->
                <div class="text-center">
                    <p class="text-candy-tertiary small mb-0">
                        ¿Ya tienes una cuenta?
                        <a href="{{ route('login') }}" class="link-candy">
                            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                        </a>
                    </p>
                </div>

                <!-- Beneficios -->
                <div class="mt-4 pt-3 border-top" style="border-color: #FCE7F3 !important;">
                    <p class="text-candy-tertiary text-center small mb-3">
                        <i class="fas fa-gift me-1" style="color: var(--candy-pink);"></i>
                        Al registrarte obtienes:
                    </p>
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">📊</div>
                                <small class="fw-bold text-candy-secondary" style="font-size: 0.7rem;">Dashboard</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">🛒</div>
                                <small class="fw-bold text-candy-secondary" style="font-size: 0.7rem;">POS Rápido</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">🤖</div>
                                <small class="fw-bold text-candy-secondary" style="font-size: 0.7rem;">IA Integrada</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(inputId, iconId) {
                const passwordInput = document.getElementById(inputId);
                const toggleIcon = document.getElementById(iconId);

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
        </script>
    @endpush
@endsection
