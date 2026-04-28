<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Mi Negocio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4361ee;
            --bg-body: #f4f7fe;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #2b3674;
            overflow-x: hidden;
        }

        /* Sidebar Style */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            z-index: 1000;
            transition: all 0.3s;
            border-right: 1px solid #e9ecef;
        }

        .sidebar-header {
            padding: 30px 25px;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link {
            padding: 12px 25px;
            color: #a3aed0;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: 0.2s;
            margin: 4px 15px;
            border-radius: 12px;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .nav-link:hover, .nav-link.active {
            background-color: #f4f7fe;
            color: var(--primary-color);
        }

        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }

        /* Main Content */
        #content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s;
        }

        .top-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 992px) {
            #sidebar { margin-left: calc(var(--sidebar-width) * -1); }
            #content { margin-left: 0; }
            #sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-rocket me-2"></i>BIZ-PRO
        </div>
        <div class="nav flex-column">
            <a href="{{ route('home') }}" class="nav-link {{ request()->is('home') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <div class="text-muted small fw-bold px-4 mt-4 mb-2 text-uppercase">Gestión</div>
            <a href="{{ route('productos.index') }}" class="nav-link"><i class="fa-solid fa-box"></i> Productos</a>
            <a href="{{ route('ventas.index') }}" class="nav-link"><i class="fa-solid fa-cart-shopping"></i> Ventas</a>
            <a href="{{ route('inventarios.index') }}" class="nav-link"><i class="fa-solid fa-list-check"></i> Inventario</a>
            <a href="{{ route('servicios.index') }}" class="nav-link"><i class="fa-solid fa-hand-holding-heart"></i> Servicios</a>
            
            <div class="text-muted small fw-bold px-4 mt-4 mb-2 text-uppercase">Configuración</div>
            <a href="{{ route('calidades.index') }}" class="nav-link"><i class="fa-solid fa-layer-group"></i> Calidades</a>
            <a href="{{ route('marcas.index') }}" class="nav-link"><i class="fa-solid fa-tags"></i> Marcas</a>
        </div>
    </nav>

    <div id="content">
        <div class="top-nav">
            <h5 class="fw-bold mb-0">Bienvenido de nuevo 👋</h5>
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>