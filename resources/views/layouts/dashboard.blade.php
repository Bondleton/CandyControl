<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CandyControl | @yield('title', 'Dashboard')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Estilos CandyControl -->
    @vite(['resources/css/app.css'])

    <style>
        /* ============================================
           DASHBOARD LAYOUT
           ============================================ */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #FDE6F1 0%, #E3FDF5 50%, #FFF5E6 100%);
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            min-height: 100vh;
        }

        /* ============================================
           SIDEBAR
           ============================================ */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 2px solid rgba(251, 182, 206, 0.3);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 2px solid #FCE7F3;
        }

        .sidebar-logo {
            width: 45px;
            height: 45px;
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(244, 63, 94, 0.3);
        }

        .sidebar-title {
            color: var(--candy-pink);
            line-height: 1.2;
        }

        .sidebar-badge {
            background: linear-gradient(45deg, #FEF3C7, #FDE68A) !important;
            color: #92400E !important;
            font-size: 0.5rem;
            letter-spacing: 0.15em;
            font-weight: 700;
        }

        /* Navegación */
        .sidebar-nav {
            flex: 1;
            padding: 1rem 0;
        }

        .nav-section-title {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--text-light);
            font-weight: 700;
            padding: 0.5rem 1.5rem;
            margin-top: 1rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 1rem;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-item:hover {
            background: linear-gradient(45deg, var(--bg-pink-light), var(--bg-amber-light));
            color: var(--candy-pink);
        }

        .nav-item.active {
            background: linear-gradient(45deg, var(--bg-pink-light), var(--bg-amber-light));
            color: var(--candy-pink);
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(244, 63, 94, 0.1);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: var(--candy-pink);
            border-radius: 0 4px 4px 0;
        }

        .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--candy-pink);
            color: white;
            font-size: 0.65rem;
            padding: 0.15em 0.5em;
            border-radius: 1rem;
            font-weight: 700;
        }

        /* Footer del Sidebar */
        .sidebar-footer {
            padding: 1rem;
            border-top: 2px solid #FCE7F3;
        }

        .user-card {
            background: #F8FAFC;
            border-radius: 1rem;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .user-card:hover {
            background: #F1F5F9;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--bg-pink-light), var(--bg-amber-light));
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--candy-pink);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .btn-logout {
            color: var(--text-tertiary);
            transition: all 0.3s ease;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
        }

        .btn-logout:hover {
            color: var(--candy-pink);
            background: var(--bg-pink-light);
        }

        /* ============================================
           TOP BAR
           ============================================ */
        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid rgba(251, 182, 206, 0.3);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title {
            color: var(--text-primary);
            font-size: 1.5rem;
        }

        .status-badge {
            background: #D1FAE5 !important;
            color: #059669 !important;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 2rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .btn-topbar {
            width: 40px;
            height: 40px;
            border-radius: 0.75rem;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .btn-topbar:hover {
            background: var(--bg-pink-light);
            border-color: var(--candy-pink);
            color: var(--candy-pink);
        }

        .notification-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            background: var(--candy-pink);
            border-radius: 50%;
            border: 2px solid white;
        }

        /* ============================================
           CONTENT AREA
           ============================================ */
        .content-area {
            padding: 1.5rem;
        }

        /* ============================================
           STAT CARDS
           ============================================ */
        .stat-card {
            background: white;
            border-radius: 1.5rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            padding: 1.5rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -10px rgba(244, 63, 94, 0.15);
            border-color: rgba(251, 182, 206, 0.5);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-value {
            color: var(--text-primary);
            line-height: 1;
        }

        .stat-label {
            color: var(--text-tertiary);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-change-positive {
            color: #059669;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .stat-change-negative {
            color: #DC2626;
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* ============================================
           TABLES
           ============================================ */
        .table-candy {
            margin-bottom: 0;
        }

        .table-candy thead th {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-light);
            font-weight: 700;
            border-bottom: 2px solid #FCE7F3;
            padding: 1rem;
            background: transparent;
        }

        .table-candy tbody td {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-primary);
            vertical-align: middle;
            padding: 1rem;
            border-bottom: 1px solid #FCE7F3;
        }

        .table-candy tbody tr:hover {
            background: #F8FAFC;
        }

        .badge-payment-efectivo {
            background: #FEF3C7 !important;
            color: #92400E !important;
            font-weight: 600;
            font-size: 0.7rem;
            padding: 0.35em 0.75em;
            border-radius: 0.5rem;
        }

        .badge-payment-tarjeta {
            background: #DBEAFE !important;
            color: #1E40AF !important;
            font-weight: 600;
            font-size: 0.7rem;
            padding: 0.35em 0.75em;
            border-radius: 0.5rem;
        }

        .badge-ticket {
            background: var(--bg-pink-light) !important;
            color: var(--candy-pink) !important;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.35em 0.75em;
            border-radius: 0.5rem;
        }

        /* ============================================
           CHART BARS
           ============================================ */
        .chart-container {
            position: relative;
        }

        .chart-bar {
            transition: all 0.3s ease;
            border-radius: 0.5rem 0.5rem 0 0;
            cursor: pointer;
            min-height: 4px;
        }

        .chart-bar:hover {
            opacity: 0.8;
            transform: scaleY(1.05);
            filter: brightness(1.1);
        }

        .chart-bar-highlight {
            border: 2px solid var(--candy-pink) !important;
            box-shadow: 0 4px 10px rgba(244, 63, 94, 0.3);
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 1rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }
        }

        /* ============================================
           SCROLLBAR PERSONALIZADA
           ============================================ */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #FCE7F3;
            border-radius: 2px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--candy-pink);
        }
    </style>
</head>

<body>
    <div class="dashboard-container">

        <!-- SIDEBAR -->
        @include('components.sidebar')

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOP BAR -->
            @include('components.topbar')

            <!-- PAGE CONTENT -->
            <div class="content-area">
                @yield('content')
            </div>

        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Menú móvil
        function toggleMobileSidebar() {
            document.querySelector('.sidebar').classList.toggle('mobile-open');
        }
    </script>

    @stack('scripts')
</body>

</html>
