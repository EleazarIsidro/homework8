<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-light bg-light px-4 shadow-sm">
        <a class="navbar-brand" href="#">Mi Sistema - Actividad 9</a>
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ir al Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-dark me-2">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn btn-dark">Registrarse</a>
            @endauth
        </div>
    </nav>
    <div class="container mt-5 text-center">
        <h1 class="display-4">Bienvenido a la Landing Page</h1>
        <p class="lead">Esta es la vista pública. Por favor inicia sesión para acceder a la zona segura.</p>
    </div>
</body>
</html>