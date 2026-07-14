@extends('layouts.auth')
@section('title', 'Iniciar Sesión')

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
                <i class="fas fa-candy-cane fa-2x"></i>
            </div>
            <h1 class="font-sweet h2 mb-1" style="color: var(--candy-pink);">CandyControl</h1>
            <p class="badge bg-warning text-dark px-3 py-1 mb-2" style="font-size: 0.7rem; letter-spacing: 0.1em;">
                <i class="fas fa-store me-1"></i> SISTEMA CONFITERO
            </p>
            <p class="text-muted small mb-0">Ingresa para gestionar tu dulcería</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Formulario de Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-secondary">
                    <i class="fas fa-envelope me-1" style="color: var(--candy-pink);"></i>Correo Electrónico
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user text-muted small"></i>
                    </span>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="tu@dulceria.com">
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
                        name="password" required autocomplete="current-password" placeholder="••••••••">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()"
                        title="Mostrar/ocultar contraseña">
                        <i class="fas fa-eye small" id="toggleIcon"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Recordarme y Olvidé contraseña -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label small text-muted" for="remember_me">
                        Recordarme
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-candy small">
                        <i class="fas fa-question-circle me-1"></i>¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            <!-- Botón de Login -->
            <button type="submit" class="btn btn-candy w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
            </button>
        </form>

        <!-- Enlace de Registro -->
        <div class="text-center">
            <p class="text-muted small mb-2">
                ¿No tienes una cuenta?
                <a href="{{ route('register') }}" class="link-candy">
                    <i class="fas fa-user-plus me-1"></i>Crear Dulcería
                </a>
            </p>
        </div>

        <!-- Footer decorativo -->
        <div class="text-center mt-3 pt-3 border-top" style="border-color: #FCE7F3 !important;">
            <small class="text-muted" style="font-size: 0.7rem;">
                <i class="fas fa-candy-cane me-1" style="color: var(--candy-pink);"></i>
                Endulzando negocios desde 2024
                <i class="fas fa-lollipop ms-1" style="color: var(--candy-pink);"></i>
            </small>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = document.getElementById('toggleIcon');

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
