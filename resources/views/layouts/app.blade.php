<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body>
    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard"></i> Sistema Gestión
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- Menú Estudiantes -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('estudiantes.*') ? 'active' : '' }}" 
                           href="#" id="estudiantesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-people"></i> Estudiantes
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('estudiantes.index') }}">
                                    <i class="bi bi-list"></i> Listar Estudiantes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('estudiantes.create') }}">
                                    <i class="bi bi-plus-circle"></i> Nuevo Estudiante
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Menú Cursos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('cursos.*') ? 'active' : '' }}" 
                           href="#" id="cursosDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-book"></i> Cursos
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('cursos.index') }}">
                                    <i class="bi bi-list"></i> Listar Cursos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('cursos.create') }}">
                                    <i class="bi bi-plus-circle"></i> Nuevo Curso
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Menú Inscripciones -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('inscripciones.*') ? 'active' : '' }}" 
                           href="#" id="inscripcionesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-pencil-square"></i> Inscripciones
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('inscripciones.index') }}">
                                    <i class="bi bi-list"></i> Listar Inscripciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('inscripciones.create') }}">
                                    <i class="bi bi-plus-circle"></i> Nueva Inscripción
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                
                <!-- Menú de usuario -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'Usuario' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="bi bi-person"></i> Mi Perfil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="py-4">
        <div class="container-fluid px-4">
            <!-- Mensajes de sesión -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> Por favor corrige los siguientes errores:
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Título de la página -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>@yield('title')</h2>
                @hasSection('page-actions')
                    <div>@yield('page-actions')</div>
                @endif
            </div>

            <!-- Contenido de la página -->
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
