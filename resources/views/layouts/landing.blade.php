<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CandyControl | @yield('title', 'Sistema Confitero')</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Lilita+One&display=swap"
        rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --candy-pink: #F43F5E;
            --candy-pink-dark: #E11D48;
            --candy-amber: #F59E0B;
            --candy-amber-dark: #D97706;
            --candy-mint: #10B981;
            --candy-purple: #8B5CF6;
            --candy-blue: #3B82F6;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .font-sweet {
            font-family: 'Lilita One', cursive !important;
        }

        body {
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-candy {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 2px solid rgba(251, 182, 206, 0.3);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-candy.scrolled {
            box-shadow: 0 10px 30px -10px rgba(244, 63, 94, 0.15);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 50%, #FFF5E6 100%);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 20% 80%, rgba(251, 182, 206, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(167, 243, 208, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(253, 230, 138, 0.1) 0%, transparent 50%);
            animation: floatBackground 20s ease-in-out infinite;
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

        /* Botones */
        .btn-candy-primary {
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber)) !important;
            border: none !important;
            color: white !important;
            font-family: 'Lilita One', cursive !important;
            font-size: 1.1rem !important;
            letter-spacing: 0.05em !important;
            border-radius: 1rem !important;
            padding: 0.875rem 2rem !important;
            box-shadow: 0 10px 25px -10px rgba(244, 63, 94, 0.4) !important;
            transition: all 0.3s ease !important;
        }

        .btn-candy-primary:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 20px 40px -15px rgba(244, 63, 94, 0.5) !important;
            background: linear-gradient(45deg, var(--candy-pink-dark), var(--candy-amber-dark)) !important;
            color: white !important;
        }

        .btn-candy-outline {
            background: transparent !important;
            border: 2px solid var(--candy-pink) !important;
            color: var(--candy-pink) !important;
            font-family: 'Lilita One', cursive !important;
            font-size: 1.1rem !important;
            letter-spacing: 0.05em !important;
            border-radius: 1rem !important;
            padding: 0.875rem 2rem !important;
            transition: all 0.3s ease !important;
        }

        .btn-candy-outline:hover {
            background: var(--candy-pink) !important;
            color: white !important;
            transform: translateY(-3px) !important;
        }

        /* Cards de características */
        .feature-card {
            background: white;
            border-radius: 1.5rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px -15px rgba(244, 63, 94, 0.2);
            border-color: rgba(251, 182, 206, 0.5);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        /* Estadísticas */
        .stat-number {
            font-family: 'Lilita One', cursive;
            font-size: 3rem;
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Pricing Cards */
        .pricing-card {
            background: white;
            border-radius: 2rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            padding: 2.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .pricing-card.popular {
            border-color: var(--candy-pink);
            box-shadow: 0 20px 40px -15px rgba(244, 63, 94, 0.3);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .badge-popular {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));
            color: white;
            font-family: 'Lilita One', cursive;
            padding: 0.5rem 2rem;
            border-radius: 2rem;
            font-size: 0.9rem;
        }

        /* Footer */
        .footer-candy {
            background: linear-gradient(135deg, #1F2937 0%, #111827 100%);
            color: white;
        }

        /* Animaciones */
        .candy-float {
            animation: candyFloat 6s ease-in-out infinite;
        }

        @keyframes candyFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .candy-spin {
            animation: candySpin 20s linear infinite;
        }

        @keyframes candySpin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Scroll suave */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>

    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Inicializar AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-candy');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
