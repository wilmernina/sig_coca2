<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIGCOCA')</title>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    >
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Logrado!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    </script>
@endif
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            @yield('navbar-left')
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ url('/') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">Contacto</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                    <i class="fas fa-search"></i>
                </a>
                <div class="navbar-search-block">
                    <form class="form-inline">
                        <div class="input-group input-group-sm">
                            <input class="form-control form-control-navbar" type="search" placeholder="Buscar">
                            <div class="input-group-append">
                                <button class="btn btn-navbar" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-item dropdown-header">3 notificaciones</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-envelope mr-2"></i> 2 mensajes nuevos
                        <span class="float-right text-muted text-sm">3 mins</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-file mr-2"></i> Reporte SIG
                        <span class="float-right text-muted text-sm">1 hr</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer">Ver todo</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item dropdown-header">{{ auth()->user()->name }}</span>
                    <div class="dropdown-divider"></div>
                    <span class="dropdown-item text-muted">Rol: {{ auth()->user()->role?->name ?? 'Sin rol' }}</span>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">Cerrar sesión</button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ url('/') }}" class="brand-link">
            <span class="brand-text font-weight-light">SIGCOCA</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=FFFFFF&background=1f6f3f"
                        class="img-circle elevation-2"
                        alt="Usuario"
                    >
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ auth()->user()->name }}</a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    @if(auth()->user()->role?->slug === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('usuarios.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Usuarios</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('roles.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Roles</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('login-logs.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-sign-in-alt"></i>
                            <p>Ingresos</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('campamentos.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-campground"></i>
                            <p>Campamentos</p>
                        </a>
                    </li>
                    @endif

                    @if(in_array(auth()->user()->role?->slug, ['admin', 'registrar_chapare', 'ver_chapare', 'operador', 'visor']))
                    <li class="nav-item">
                        <a href="{{ route('monitoreo.coca') }}" class="nav-link">
                            <i class="nav-icon fas fa-map-marked-alt"></i>
                            <p>Monitoreo Coca</p>
                        </a>
                    </li>
                    @endif

                    @if(in_array(auth()->user()->role?->slug, ['admin', 'registrar_yungas', 'ver_yungas', 'operador', 'visor']))
                    <li class="nav-item">
                        <a href="{{ route('monitoreo.coca_1') }}" class="nav-link">
                            <i class="nav-icon fas fa-map-marked-alt"></i>
                            <p>Monitoreo coca_1</p>
                        </a>
                    </li>
                    @endif

                    <li class="nav-header">MENSURAS DIARIAS</li>
                    <li class="nav-item">
                        <a href="{{ route('mensuras.yungas') }}" class="nav-link">
                            <i class="nav-icon fas fa-table"></i>
                            <p>Yungas (UDESY)</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mensuras.tropico') }}" class="nav-link">
                            <i class="nav-icon fas fa-table"></i>
                            <p>Trópico (UDESTRO)</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ubicaciones-mensura.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>Configurar Ubicaciones</p>
                        </a>
                    </li>

                    @if(auth()->user()->role?->slug === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('control.coca.yungas') }}" class="nav-link">
                            <i class="nav-icon fas fa-map"></i>
                            <p>Control Coca Yungas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('control.coca.tropico') }}" class="nav-link">
                            <i class="nav-icon fas fa-map"></i>
                            <p>Control Coca Tropico</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('geophotos.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-camera"></i>
                            <p>CARGAR GEOFOTOS</p>
                        </a>
                    </li>
                    <li class="nav-header">REPORTES</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon far fa-file-alt"></i>
                            <p>Reportes</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('erradicacion.coca') }}" class="nav-link">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>Erradicación Coca</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Análisis</p>
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        @yield('content')
    </div>

    <footer class="main-footer">
        <strong>SIGCOCA</strong> &copy; {{ date('Y') }}.
        <div class="float-right d-none d-sm-inline-block">Geoportal</div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>

