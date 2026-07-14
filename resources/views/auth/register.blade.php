@extends('layouts.auth')
@section('title', 'Registrar Dulcería')

@section('content')
    <div class="auth-card card shadow-lg p-4 p-md-5 fade-in-up">

        <!-- Botón Volver al Inicio -->
        <div class="mb-3">
            <a href="{{ route('welcome') }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span class="fw-semibold">Volver</span>
            </a>
        </div>

        <!-- Logo y Encabezado -->
        <div class="text-center mb-4">
            <div class="logo-icon mx-auto mb-3">
                <i class="fas fa-store-alt fa-2x"></i>
            </div>
            <h1 class="font-sweet h2 mb-1" style="color: var(--candy-pink);">Abrir Dulcería</h1>
            <p class="badge bg-warning text-dark px-3 py-1 mb-2" style="font-size: 0.7rem; letter-spacing: 0.1em;">
                <i class="fas fa-star me-1"></i> NUEVO COMIENZO
            </p>
            <p class="text-muted small mb-0">Crea tu cuenta en CandyControl</p>
        </div>

        <!-- Formulario de Registro -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nombre -->
            <div class="mb-3">
                <label for="name" class="form-label small fw-bold text-secondary">
                    <i class="fas fa-user me-1" style="color: var(--candy-pink);"></i>Nombre Completo
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user-circle text-muted small"></i>
                    </span>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        placeholder="Don Sugariano">
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-secondary">
                    <i class="fas fa-envelope me-1" style="color: var(--candy-pink);"></i>Correo Electrónico
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-at text-muted small"></i>
                    </span>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="username"
                        placeholder="contacto@dulceria.com">
                    @error('email')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Contraseña -->
            <div class="mb-3">
                <label for="password" class="form-label small fw-bold text-secondary">
                    <i class="fas fa-lock me-1" style="color: var(--candy-pink);"></i>Contraseña
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-key text-muted small"></i>
                    </span>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="togglePassword('password', 'toggleIcon1')" title="Mostrar/ocultar contraseña">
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
                <label for="password_confirmation" class="form-label small fw-bold text-secondary">
                    <i class="fas fa-check-double me-1" style="color: var(--candy-pink);"></i>Confirmar Contraseña
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-shield-alt text-muted small"></i>
                    </span>
                    <input id="password_confirmation" type="password" class="form-control" name="password_confirmation"
                        required autocomplete="new-password" placeholder="Repite tu contraseña">
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="togglePassword('password_confirmation', 'toggleIcon2')" title="Mostrar/ocultar contraseña">
                        <i class="fas fa-eye small" id="toggleIcon2"></i>
                    </button>
                </div>
            </div>

            <!-- Términos y Condiciones -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" required id="terminos">
                <label class="form-check-label small text-muted" for="terminos">
                    Acepto los
                    <a href="#" class="link-candy">Términos y Condiciones</a>
                    y la
                    <a href="#" class="link-candy">Política de Privacidad</a>
                </label>
            </div>

            <!-- Botón de Registro -->
            <button type="submit" class="btn btn-candy w-100 mb-3">
                <i class="fas fa-store-alt me-2"></i>Abrir Mi Dulcería
            </button>
        </form>

        <!-- Enlace de Login -->
        <div class="text-center">
            <p class="text-muted small mb-0">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}" class="link-candy">
                    <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                </a>
            </p>
        </div>

        <!-- Beneficios -->
        <div class="mt-4 pt-3 border-top" style="border-color: #FCE7F3 !important;">
            <p class="text-muted text-center small mb-3">
                <i class="fas fa-gift me-1" style="color: var(--candy-pink);"></i>
                Al registrarte obtienes:
            </p>
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div class="p-2">
                        <div style="font-size: 1.5rem;">📊</div>
                        <small class="fw-bold text-muted" style="font-size: 0.7rem;">Dashboard</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2">
                        <div style="font-size: 1.5rem;">🛒</div>
                        <small class="fw-bold text-muted" style="font-size: 0.7rem;">POS Rápido</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2">
                        <div style="font-size: 1.5rem;">🤖</div>
                        <small class="fw-bold text-muted" style="font-size: 0.7rem;">IA Integrada</small>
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
