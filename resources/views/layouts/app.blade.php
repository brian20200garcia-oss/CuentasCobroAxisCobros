<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Gestión Cuentas de Cobro</title>

    <!-- Styles (Usaremos Bootstrap CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome (Para Iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40; /* Dark color */
            padding-top: 56px; /* Altura del navbar superior */
            color: #f8f9fa;
            /* ¡NUEVO! Transición suave */
            transition: margin-left 0.3s ease-in-out;
        }
        .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.1rem;
            font-weight: 500;
        }
        .sidebar .nav-link {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 1.1em;
            color: #ced4da;
            display: block;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .content {
            margin-left: 250px; /* Espacio para el sidebar */
            padding-top: 70px; /* Espacio para el navbar superior */
            padding-bottom: 20px;
            /* ¡NUEVO! Transición suave */
            transition: margin-left 0.3s ease-in-out;
        }
        .card {
            border: 0;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem 0 rgba(0, 0, 0, 0.1);
        }
        .card-header {
            font-weight: 500;
        }
        /* Estilos para las tarjetas del dashboard */
        .card-icon {
            font-size: 2.5rem;
            opacity: 0.3;
        }
        .border-left-primary { border-left: .25rem solid #0d6efd !important; }
        .border-left-success { border-left: .25rem solid #198754 !important; }
        .border-left-info { border-left: .25rem solid #0dcaf0 !important; }
        .border-left-danger { border-left: .25rem solid #dc3545 !important; }
        .border-left-warning { border-left: .25rem solid #ffc107 !important; }

        /* Contenedor de notificaciones "Toast" */
        .toast-container {
            z-index: 1080;
        }
        
        /* =============================================== */
        /* ¡NUEVO! ESTILOS PARA EL MENÚ COLAPSABLE */
        /* =============================================== */
        #app.sidebar-toggled .sidebar {
            margin-left: -250px; /* Oculta el sidebar */
        }
        #app.sidebar-toggled .content {
            margin-left: 0; /* Expande el contenido */
        }
    </style>
</head>
<body>
    {{-- ¡NUEVO! Se añade la clase 'sidebar-toggled' al div#app si está en localStorage --}}
    <div id="app">
        
        {{-- Navbar Superior --}}
        <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm fixed-top">
            <div class="container-fluid">
                
                {{-- =============================================== --}}
                {{-- ¡NUEVO! Botón de Hamburguesa (Toggle) --}}
                {{-- =============================================== --}}
                <button class="btn btn-dark me-2" id="sidebarToggle" type="button" title="Ocultar/Mostrar menú">
                    <i class="fas fa-bars"></i>
                </button>

                <a class="navbar-brand" href="{{ url('/dashboard') }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    Gestión Cuentas de Cobro
                </a>
                
                {{-- Menú de usuario (Derecha) --}}
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" vpre>
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </nav>

        {{-- =============================================== --}}
        {{-- Sidebar de Navegación (Sin cambios internos) --}}
        {{-- =============================================== --}}
        <div class="sidebar">
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
                <span>Módulos</span>
            </h6>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>

                {{-- === VISTAS DE CONTRATISTA === --}}
                @if(Auth::check() && Auth::user()->hasRole('contratista'))
                    
                    {{-- --- ¡NUEVO ENLACE AÑADIDO AQUÍ! --- --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('contratos.micontrato') ? 'active' : '' }}" href="{{ route('contratos.micontrato') }}">
                            <i class="fas fa-file-signature"></i>
                            Mis Contratos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('documentos.index') ? 'active' : '' }}" href="{{ route('documentos.index') }}">
                            <i class="fas fa-folder-open"></i>
                            Mis Documentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('cuentas.index') ? 'active' : '' }}" href="{{ route('cuentas.index') }}">
                            <i class="fas fa-file-alt"></i>
                            Mis Cuentas de Cobro
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('cuentas.create') ? 'active' : '' }}" href="{{ route('cuentas.create') }}">
                            <i class="fas fa-plus-circle"></i>
                            Crear Cuenta Nueva
                        </a>
                    </li>
                @endif
                
                {{-- === VISTAS DE APROBADORES (Contabilidad, Supervisor, etc.) === --}}
                @if(Auth::check() && !Auth::user()->hasRole('contratista') && !Auth::user()->hasRole('alcalde'))
                    <li class="nav-item">
                        <a class="nav-link {{ (Request::routeIs('cuentas.index') || Request::routeIs('cuentas.show')) ? 'active' : '' }}" href="{{ route('cuentas.index') }}">
                            <i class="fas fa-file-alt"></i>
                            Revisar Cuentas
                        </a>
                    </li>
                @endif
                
                {{-- === VISTAS DE ADMINISTRACIÓN (Alcalde y Contabilidad) === --}}
                @if(Auth::check() && (Auth::user()->hasRole('alcalde') || Auth::user()->hasRole('contabilidad')))
                    <h6 class="sidebar-heading d-flex px-3 mt-4 mb-1 text-muted text-uppercase">
                        <span>ADMINISTRACIÓN</span>
                    </h6>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('contratos.*') ? 'active' : '' }}" href="{{ route('contratos.index') }}">
                            <i class="fas fa-file-signature"></i>
                            Gestionar Contratos
                        </a>
                    </li>
                @endif

                {{-- === VISTAS DE SUPER-ADMIN (Solo Alcalde) === --}}
                @if(Auth::check() && Auth::user()->hasRole('alcalde'))
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="fas fa-users-cog"></i>
                            Gestionar Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                            <i class="fas fa-user-shield"></i>
                            Gestionar Roles
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Contenido Principal --}}
        <main class="content">
            {{-- 
                ¡CORRECCIÓN DEFINITIVA!
                Añadimos el container-fluid aquí, en el layout principal.
                Esto asegura que TODAS las páginas (Dashboard, Cuentas, etc.)
                se comporten exactamente igual.
            --}}
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Contenedor para las notificaciones "Toast" --}}
    <div class="toast-container position-fixed top-0 end-0 p-3">
        {{-- Aquí se insertarán los toasts --}}
    </div>
    
    <!-- Scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- === LIBRERÍA PARA FIRMA DIGITAL === --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    {{-- Script para mostrar Toasts (Mensajes de éxito) --}}
    <script>
        /**
         * Muestra una notificación toast.
         * @param {string} message - El mensaje a mostrar.
         * @param {string} type - 'success' (verde) o 'error' (rojo).
         */
        function showToast(message, type = 'success') {
            const toastContainer = document.querySelector('.toast-container');
            if (!toastContainer) return;

            const toastId = 'toast-' + Math.random().toString(36).substr(2, 9);
            const toastClass = type === 'success' ? 'text-bg-success' : 'text-bg-danger';

            const toastHTML = `
                <div class="toast ${toastClass} border-0" role="alert" aria-live="assertive" aria-atomic="true" id="${toastId}">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-times-circle'} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHTML);
            
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, { delay: 5000 }); // 5 segundos
            toast.show();

            // Limpiar del DOM después de que se oculte
            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }

        // Detectar si hay un mensaje de sesión (éxito o error) y mostrarlo
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif

            @if (session('error'))
                showToast("{{ session('error') }}", 'error');
            @endif
            
            
            // ===============================================
            // ¡NUEVO! LÓGICA PARA EL MENÚ COLAPSABLE
            // ===============================================
            const appContainer = document.getElementById('app');
            const sidebarToggle = document.getElementById('sidebarToggle');

            // 1. Cargar el estado guardado (si existe)
            if (localStorage.getItem('sidebarToggled') === 'true') {
                appContainer.classList.add('sidebar-toggled');
            }

            // 2. Escuchar el clic en el botón
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(event) {
                    event.preventDefault();
                    
                    // Añadir o quitar la clase del contenedor principal
                    appContainer.classList.toggle('sidebar-toggled');
                    
                    // 3. Guardar el estado (true o false) en localStorage
                    localStorage.setItem(
                        'sidebarToggled', 
                        appContainer.classList.contains('sidebar-toggled')
                    );
                });
            }
        });
    </script>
    
    {{-- Scripts específicos de la página (para la firma digital, etc.) --}}
    @stack('scripts')
</body>
</html>