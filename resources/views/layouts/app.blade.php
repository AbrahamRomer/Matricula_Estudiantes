<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Aplicación')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar {
            background-color: #198754 !important; /* verde */
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background-color: #198754;
            color: white;
        }
        .btn-custom:hover {
            background-color: #146c43;
        }
        footer {
            background: #198754;
            color: white;
            padding: 10px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('estudiantes.index') }}">Mi Aplicación</a>
            <div>
                @auth
                    <a href="{{ route('logout') }}" class="btn btn-light btn-sm">Cerrar sesión</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="container my-4">
        @yield('content')
    </div>
    

    <footer>
        <p>Matricula de estudiantes</p>
    </footer>
</body>
</html>
