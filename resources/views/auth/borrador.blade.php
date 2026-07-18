@extends('layouts.auth')
@section('title', 'Registrar Dulcería')

@section('content')
    <div class="row g-0 auth-container">
        <!-- Columna Izquierda: Info del Sistema y Logo -->
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center"
            style="background: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 50%, #FFF5E6 100%);">
            <div class="text-center p-5">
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
                style="max-width: 520px; border: none; border-radius: 20px;">

                <div class="mb-3">
                    <a href="{{ route('welcome') }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fas fa-arrow-left me-2"></i>
                        <span class="fw-semibold">Volver al Inicio</span>
                    </a>
                </div>

                <h4 class="fw-bold mb-1 text-candy-primary">Crea tu cuenta</h4>
                <p class="small mb-4 text-candy-tertiary">Comienza a gestionar tu dulcería</p>

                <!-- ¡IMPORTANTE! enctype="multipart/form-data" es necesario para subir archivos -->
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Logo de la Dulcería -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-image me-1" style="color: var(--candy-pink);"></i>Logo de tu Dulcería
                            <span class="text-candy-tertiary">(opcional)</span>
                        </label>

                        <div class="text-center mb-2">
                            <div id="avatarPreview" class="mx-auto"
                                style="width: 100px; height: 100px; border-radius: 50%;
                                        background: linear-gradient(135deg, #FCE7F3, #FEF3C7);
                                        display: flex; align-items: center; justify-content: center;
                                        border: 3px dashed #FCE7F3;
                                        overflow: hidden;
                                        cursor: pointer;
                                        transition: all 0.3s ease;"
                                onclick="document.getElementById('avatar').click()">
                                <div id="avatarPlaceholder" class="text-center">
                                    <i class="fas fa-camera fa-2x mb-1" style="color: var(--candy-pink);"></i>
                                    <p class="mb-0" style="font-size: 0.6rem; color: var(--text-tertiary);">Subir Logo</p>
                                </div>
                                <img id="avatarImage" src="" alt="Preview"
                                    style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>

                        <input type="file" id="avatar" name="avatar"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="d-none"
                            onchange="previewAvatar(event)">

                        <div class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                onclick="document.getElementById('avatar').click()">
                                <i class="fas fa-upload me-1"></i> Seleccionar Logo
                            </button>
                            <button type="button" id="btnRemoveAvatar"
                                class="btn btn-sm btn-outline-danger rounded-pill px-3 d-none" onclick="removeAvatar()">
                                <i class="fas fa-times me-1"></i> Quitar
                            </button>
                        </div>

                        @error('avatar')
                            <div class="text-danger small mt-1 text-center">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror

                        <small class="text-candy-tertiary d-block text-center mt-1" style="font-size: 0.7rem;">
                            Formatos: JPG, PNG, GIF, WebP • Máx: 2MB
                        </small>
                    </div>

                    <!-- Nombre Completo -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-user me-1" style="color: var(--candy-pink);"></i>Nombre Completo
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user-circle text-candy-tertiary small"></i>
                            </span>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autofocus
                                placeholder="Don Sugariano">
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nombre de la Dulcería -->
                    <div class="mb-3">
                        <label for="puesto" class="form-label small fw-bold text-candy-secondary">
                            <i class="fas fa-store me-1" style="color: var(--candy-pink);"></i>Nombre de tu Dulcería
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-store-alt text-candy-tertiary small"></i>
                            </span>
                            <input id="puesto" type="text"
                                class="form-control @error('puesto') is-invalid @enderror" name="puesto"
                                value="{{ old('puesto') }}" placeholder="Dulcería Sugariano">
                            @error('puesto')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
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
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" required placeholder="contacto@dulceria.com">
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
                                class="form-control @error('telefono') is-invalid @enderror" name="telefono"
                                value="{{ old('telefono') }}" placeholder="+52 55 1234 5678">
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
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                placeholder="Mínimo 8 caracteres">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="togglePassword('password', 'toggleIcon1')" title="Mostrar/ocultar">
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
                            <input id="password_confirmation" type="password" class="form-control"
                                name="password_confirmation" required placeholder="Repite tu contraseña">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="togglePassword('password_confirmation', 'toggleIcon2')" title="Mostrar/ocultar">
                                <i class="fas fa-eye small" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Términos -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" required id="terminos">
                        <label class="form-check-label small text-candy-tertiary" for="terminos">
                            Acepto los <a href="#" class="link-candy">Términos y Condiciones</a>
                            y la <a href="#" class="link-candy">Política de Privacidad</a> 🍬
                        </label>
                    </div>

                    <button type="submit" class="btn btn-candy-primary w-100 mb-3">
                        <i class="fas fa-store-alt me-2"></i>Abrir Mi Dulcería
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-candy-tertiary small mb-0">
                        ¿Ya tienes una cuenta?
                        <a href="{{ route('login') }}" class="link-candy">
                            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                        </a>
                    </p>
                </div>

                <div class="mt-4 pt-3 border-top" style="border-color: #FCE7F3 !important;">
                    <p class="text-candy-tertiary text-center small mb-3">
                        <i class="fas fa-gift me-1" style="color: var(--candy-pink);"></i> Al registrarte obtienes:
                    </p>
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">📊</div><small class="fw-bold text-candy-secondary"
                                    style="font-size: 0.7rem;">Dashboard</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">🛒</div><small class="fw-bold text-candy-secondary"
                                    style="font-size: 0.7rem;">POS Rápido</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2">
                                <div style="font-size: 1.5rem;">🤖</div><small class="fw-bold text-candy-secondary"
                                    style="font-size: 0.7rem;">IA Integrada</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Toggle contraseña
            function togglePassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }

            // ⭐ FUNCIONES PARA EL AVATAR/LOGO ⭐
            function previewAvatar(event) {
                const file = event.target.files[0];

                if (!file) return;

                // Validar tipo de archivo
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Formato no válido. Usa: JPG, PNG, GIF o WebP');
                    event.target.value = '';
                    return;
                }

                // Validar tamaño (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('La imagen no debe pesar más de 2MB');
                    event.target.value = '';
                    return;
                }

                // Mostrar preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarImage').src = e.target.result;
                    document.getElementById('avatarImage').style.display = 'block';
                    document.getElementById('avatarPlaceholder').style.display = 'none';
                    document.getElementById('btnRemoveAvatar').classList.remove('d-none');
                    document.getElementById('avatarPreview').style.border = '3px solid var(--candy-pink)';
                };
                reader.readAsDataURL(file);
            }

            function removeAvatar() {
                document.getElementById('avatar').value = '';
                document.getElementById('avatarImage').style.display = 'none';
                document.getElementById('avatarPlaceholder').style.display = 'block';
                document.getElementById('btnRemoveAvatar').classList.add('d-none');
                document.getElementById('avatarPreview').style.border = '3px dashed #FCE7F3';
            }
        </script>
    @endpush
@endsection
