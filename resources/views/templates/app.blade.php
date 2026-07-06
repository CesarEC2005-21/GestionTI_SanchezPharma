<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Font Awesome Kit JS --}}
    <script src="https://kit.fontawesome.com/6e6003d0c3.js" crossorigin="anonymous"></script>

    {{-- Estilos locales --}}
    @vite('resources/css/style-general.css')
    @stack('styles')
</head>
<body>
    @include('layouts.header')

    <main class="main-content">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- @vite('resources/js/app.js') --}}
    @stack('scripts')
</body>
</html>