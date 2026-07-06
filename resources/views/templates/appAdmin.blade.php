<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Font Awesome Kit JS --}}
    <script src="https://kit.fontawesome.com/6e6003d0c3.js" crossorigin="anonymous"></script>

    @vite('resources/css/style-generalAdmin.css')
    @stack('styles')
</head>
<body>
    @include('layouts.adminHeader')

    <main class="main-content">
        @yield('content')
    </main>

    @include('layouts.adminFooter')

    {{-- @vite('resources/js/admin.js') --}}
    @stack('scripts')
</body>
</html>