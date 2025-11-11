<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Gestor de Actividades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container text-center mt-5">
        <h1 class="mb-4">🎓 Gestor de Actividades Escolares</h1>
        <p>Bienvenido a tu aplicación Laravel.</p>
        <a href="{{ route('actividades.index') }}" class="btn btn-primary mt-3">Ver Actividades</a>
        <a href="{{ route('inscripcion.index') }}" class="btn btn-primary mt-3">Ver Inscripcion</a>
        <a href="{{ route('alumnos.index') }}" class="btn btn-primary mt-3">Ver alumnos</a>
    </div>
</body>
</html>
