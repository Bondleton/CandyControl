<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CandyControl | @yield('title', 'Autenticación')</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Lilita+One&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --candy-pink: #F43F5E;
            --candy-pink-dark: #E11D48;
            --candy-amber: #F59E0B;
            --candy-amber-dark: #D97706;
            --candy-mint: #10B981;
            --candy-mint-light: #D1FAE5;
            --candy-pink-light: #FCE7F3;
            --candy-cream: #FFF5E6;
            --candy-gradient: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 50%, #FFF5E6 100%);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .font-sweet {
            font-family: 'Lilita One', cursive !important;
        }

        body {
            background: var(--candy-gradient);
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Fondo animado con dulces */
        .candy-background::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 20% 80%, rgba(251, 182, 206, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(167, 243, 208, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(253, 230, 138, 0.15) 0%, transparent 50%);
            animation: floatBackground 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes floatBackground {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            33% {
                transform: translate(-1%, 1%) rotate(1deg);
            }

            66% {
                transform: translate(1%, -1%) rotate(-1deg);
            }
        }

        /* Cards de autenticación */
        .auth-card {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            border: 2px solid rgba(251, 182, 206, 0.3) !important;
            border-radius: 1.5rem !important;
            box-shadow: 0 20px 60px -20px rgba(244, 63, 94, 0.2) !important;
            position: relative;
            z-index: 1;
        }

        /* Inputs personalizados */
        .form-control:focus {
            border-color: var(--candy-pink) !important;
            box-shadow: 0 0 0 0.25rem rgba(244, 63, 94, 0.15) !important;
        }

        .input-group-text {
            background-color: #F8FAFC !important;
            border-color: #FCE7F3 !important;
        }

        .form-control {
            border-color: #FCE7F3 !important;
            background-color: #F8FAFC !important;
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem !important;
            font-weight: 500 !important;
        }

        .form-control:hover {
            border-color: var(--candy-pink) !important;
        }

        /* Botones candy */
        .btn-candy {
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber)) !important;
            border: none !important;
            color: white !important;
            font-family: 'Lilita One', cursive !important;
            font-size: 1.1rem !important;
            letter-spacing: 0.05em !important;
            border-radius: 0.75rem !important;
            padding: 0.875rem !important;
            box-shadow: 0 10px 25px -10px rgba(244, 63, 94, 0.4) !important;
            transition: all 0.3s ease !important;
        }

        .btn-candy:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 15px 35px -10px rgba(244, 63, 94, 0.5) !important;
            background: linear-gradient(45deg, var(--candy-pink-dark), var(--candy-amber-dark)) !important;
        }

        .btn-candy:active {
            transform: translateY(0) !important;
        }

        /* Links */
        .link-candy {
            color: var(--candy-pink) !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
        }

        .link-candy:hover {
            color: var(--candy-pink-dark) !important;
            text-decoration: underline !important;
        }

        /* Logo animado */
        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 10px 25px -5px rgba(244, 63, 94, 0.3);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Dulces flotantes */
        .floating-candy {
            position: fixed;
            font-size: 2.5rem;
            animation: candyFloat 6s ease-in-out infinite;
            opacity: 0.6;
            pointer-events: none;
            z-index: 0;
        }

        .floating-candy:nth-child(1) {
            top: 8%;
            left: 8%;
            animation-delay: 0s;
        }

        .floating-candy:nth-child(2) {
            top: 15%;
            right: 10%;
            animation-delay: 1.5s;
        }

        .floating-candy:nth-child(3) {
            bottom: 15%;
            left: 15%;
            animation-delay: 3s;
        }

        .floating-candy:nth-child(4) {
            bottom: 10%;
            right: 8%;
            animation-delay: 4.5s;
        }

        @keyframes candyFloat {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-25px) rotate(10deg);
            }
        }

        /* Alerta de error personalizada */
        .alert-candy {
            background-color: #FEF2F2 !important;
            border: 1px solid #FECACA !important;
            border-radius: 0.75rem !important;
            color: #DC2626 !important;
            font-size: 0.8rem !important;
            font-weight: 600 !important;
        }

        /* Checkbox personalizado */
        .form-check-input:checked {
            background-color: var(--candy-pink) !important;
            border-color: var(--candy-pink) !important;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(244, 63, 94, 0.15) !important;
        }

        /* Animación de entrada */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Badges */
        .badge-candy {
            background-color: var(--candy-pink-light) !important;
            color: var(--candy-pink) !important;
            font-weight: 600 !important;
            padding: 0.35em 0.65em !important;
            border-radius: 0.5rem !important;
        }
    </style>
</head>

<body class="candy-background">

    <!-- Dulces flotantes decorativos -->
    <div class="floating-candy">🍬</div>
    <div class="floating-candy">🍭</div>
    <div class="floating-candy">🍫</div>
    <div class="floating-candy">🧁</div>

    <!-- Contenido Principal -->
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="position-relative z-1 w-100" style="max-width: 460px;">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script para animación de entrada -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.auth-card');
            if (card) {
                card.classList.add('fade-in-up');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
