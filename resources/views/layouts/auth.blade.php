<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Login')</title>

  {{-- Fuente opcional --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="auth-bg min-h-screen text-slate-200" style="font-family:'Inter', ui-sans-serif, system-ui;">
  {{-- Contenedor centrado --}}
  <main class="min-h-screen flex items-center justify-center px-4">
    @yield('content')
  </main>
</body>
</html>
