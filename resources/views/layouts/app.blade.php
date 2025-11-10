<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TPLink Bolivia - Sistema de Gestión')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tema personalizado -->
    <link href="{{ asset('css/admin-theme.css') }}" rel="stylesheet">
    
    <style>
        /* Ajustes específicos para layout */
        body {
            overflow-x: hidden;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            padding: 20px 0;
            z-index: 1000;
            overflow-y: auto;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        }
        
        .sidebar .nav-link {
            color: #e2e8f0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
            color: #fff;
        }
        
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #fff;
            color: #fff;
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            background: #f1f5f9;
        }
        
        .content-header {
            background: white;
            padding: 20px 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 0;
        }
        
        .content-body {
            padding: 30px;
        }
        
        .logo {
            font-size: 20px;
            font-weight: 700;
            color: white;
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }
        
        .logo i {
            margin-right: 8px;
            color: #60a5fa;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .content-body {
                padding: 20px;
            }
        }
        
        /* Estilos específicos para dropdown del sidebar */
        .sidebar .dropdown-toggle::after {
            float: right;
            margin-top: 8px;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-network-wired"></i>
            TPLink Bolivia
        </div>
        
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
            
            <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}">
                <i class="fas fa-users me-2"></i>
                Clientes
            </a>
            
            <a class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}" href="{{ route('inventario.index') }}">
                <i class="fas fa-boxes me-2"></i>
                Inventario
            </a>
            
            <a class="nav-link {{ request()->routeIs('soporte.*') ? 'active' : '' }}" href="{{ route('soporte.index') }}">
                <i class="fas fa-headset me-2"></i>
                Soporte Técnico
            </a>
            
            <!-- Menú de Finanzas con submenú -->
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('deudas.*') || request()->routeIs('pagos.*') || request()->routeIs('finanzas.*') ? 'active' : '' }}" 
                   href="#" 
                   id="finanzasToggle" 
                   onclick="toggleFinanzasMenu(); return false;"
                   role="button">
                    <i class="fas fa-chart-line me-2"></i>
                    Finanzas
                    <i class="fas fa-chevron-down float-end mt-1" id="finanzasChevron"></i>
                </a>
                <div class="submenu" id="finanzasSubmenu">
                    <!-- Gestión Principal de Pagos -->
                    <a class="submenu-item {{ request()->routeIs('deudas.*') ? 'active' : '' }}" href="{{ route('deudas.index') }}">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Deudas Pendientes
                    </a>
                    <a class="submenu-item {{ request()->routeIs('pagos.*') ? 'active' : '' }}" href="{{ route('pagos.index') }}">
                        <i class="fas fa-chart-bar me-2"></i>
                        Reporte de Pagos
                    </a>
                    <a class="submenu-item" href="{{ route('finanzas.lista-pagos') }}">
                        <i class="fas fa-list me-2"></i>
                        Lista de Pagos
                    </a>
                    <hr class="submenu-divider">
                    <!-- Métodos de Pago - Posición Prominente -->
                    <a class="submenu-item" href="{{ route('finanzas.formas-pago') }}">
                        <i class="fas fa-credit-card me-2"></i>
                        Métodos de Pago
                    </a>
                    <hr class="submenu-divider">
                    <!-- Ingresos y Análisis -->
                    <a class="submenu-item" href="{{ route('finanzas.otros-ingresos') }}">
                        <i class="fas fa-plus-circle me-2"></i>
                        Otros Ingresos
                    </a>
                    <a class="submenu-item" href="{{ route('finanzas.estadisticas') }}">
                        <i class="fas fa-chart-pie me-2"></i>
                        Estadísticas
                    </a>
                    <a class="submenu-item" href="{{ route('finanzas.contabilidad') }}">
                        <i class="fas fa-calculator me-2"></i>
                        Contabilidad
                    </a>
                    <hr class="submenu-divider">
                    <!-- Herramientas -->
                    <a class="submenu-item" href="{{ route('finanzas.registrar-excel') }}">
                        <i class="fas fa-file-excel me-2"></i>
                        Importar desde Excel
                    </a>
                </div>
            </div>
            
            <a class="nav-link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}" href="{{ route('proveedores.index') }}">
                <i class="fas fa-truck me-2"></i>
                Proveedores
            </a>
            
            <a class="nav-link {{ request()->routeIs('planes-internet.*') ? 'active' : '' }}" href="{{ route('planes-internet.index') }}">
                <i class="fas fa-wifi me-2"></i>
                Planes de Internet
            </a>
            
            <a class="nav-link {{ request()->routeIs('equipos-red.*') ? 'active' : '' }}" href="{{ route('equipos-red.index') }}">
                <i class="fas fa-network-wired me-2"></i>
                Equipos de Red
            </a>
            
            <a class="nav-link {{ request()->routeIs('zonas.*') ? 'active' : '' }}" href="{{ route('zonas.index') }}">
                <i class="fas fa-map-marked-alt me-2"></i>
                Zonas
            </a>
            
            <a class="nav-link {{ request()->routeIs('contratos.*') ? 'active' : '' }}" href="{{ route('contratos.index') }}">
                <i class="fas fa-file-contract me-2"></i>
                Contratos
            </a>
            
            <a class="nav-link {{ request()->routeIs('notificaciones.*') ? 'active' : '' }}" href="{{ route('notificaciones.index') }}">
                <i class="fab fa-whatsapp me-2"></i>
                Notificaciones
            </a>
            
            @if(auth()->user()->rol === 'admin')
            <hr class="my-3">
            <small class="text-white-50 px-3 mb-2">ADMINISTRACIÓN</small>
            
            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.usuarios') }}">
                <i class="fas fa-users-cog me-2"></i>
                Usuarios
            </a>
            
            <a class="nav-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}" href="{{ route('configuracion.sistema') }}">
                <i class="fas fa-cog me-2"></i>
                Configuración
            </a>
            @endif
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                
                <div class="d-flex align-items-center">
                    <!-- Mobile menu button -->
                    <button class="btn btn-outline-secondary d-lg-none me-3" type="button" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- User dropdown -->
                    <div class="dropdown">
                        <a class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i>
                            {{ auth()->user()->name }}
                            <span class="badge bg-primary ms-2">TÉCNICO</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('auth.change-password') }}">
                                <i class="fas fa-key me-2"></i>Cambiar Contraseña
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content Body -->
        <div class="content-body">
            <!-- Global Toasts for flash messages -->
            @php
                $toastType = session('success') ? 'success' : (session('error') ? 'danger' : ($errors->any() ? 'danger' : null));
                $toastMsg = session('success') ?? session('error') ?? ($errors->any() ? ('Se encontraron ' . $errors->count() . ' errores. Revisa el formulario.') : null);
            @endphp
            @if($toastType && $toastMsg)
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
                <div id="globalToast" class="toast align-items-center text-white bg-{{ $toastType }} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3200">
                    <div class="d-flex">
                        <div class="toast-body">
                            {{ $toastMsg }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- CSRF Token for AJAX -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('show');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.querySelector('.btn[onclick="toggleSidebar()"]');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggleBtn.contains(e.target) && 
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    </script>
    
    <script>
    function toggleFinanzasMenu() {
        console.log('🔄 toggleFinanzasMenu() llamada');
        const submenu = document.getElementById('finanzasSubmenu');
        const chevron = document.getElementById('finanzasChevron');
        
        console.log('📋 Submenu encontrado:', submenu);
        console.log('📋 Chevron encontrado:', chevron);
        
        if (submenu) {
            const isVisible = submenu.classList.contains('show');
            console.log('👁️ Estado actual:', isVisible ? 'VISIBLE' : 'OCULTO');
            
            if (isVisible) {
                submenu.classList.remove('show');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
                console.log('⬆️ Ocultando submenu');
            } else {
                submenu.classList.add('show');
                if (chevron) chevron.style.transform = 'rotate(180deg)';
                console.log('⬇️ Mostrando submenu');
            }
        } else {
            console.error('❌ No se encontró el elemento finanzasSubmenu');
        }
    }
    </script>
    <script>
        // Auto-show global toast if present
        document.addEventListener('DOMContentLoaded', function() {
            var toastEl = document.getElementById('globalToast');
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            }
        });
    </script>
    
    @yield('scripts')
    @stack('scripts')
</body>
</html>
