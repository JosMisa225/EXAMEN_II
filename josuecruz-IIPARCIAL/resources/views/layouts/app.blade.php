<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración de Equipos Informáticos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        main { max-width: 960px; margin: auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, button { padding: 8px; margin: 4px 0; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .error { color: #b00020; }
        .exito { color: #14613e; font-weight: bold; }
        .acciones { display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
<main>
    @auth
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
            <span>Sesión activa: <strong>{{ auth()->user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>
    @endauth

    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('contenido')
</main>
</body>
</html>