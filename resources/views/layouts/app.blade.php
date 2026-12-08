<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Project Manager')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Page styles follow the global foundation; shared navigation styles are loaded last. --}}
    @vite(['resources/css/layouts/app.css'])
    @stack('styles')
    @vite(['resources/css/components/sidebar.css', 'resources/css/components/topbar.css', 'resources/js/components/sidebar.js'])
</head>
<body>
    @include('components.sidebar')

    <main class="main @yield('main-class')">
        {{-- The topbar stays independent from both global and sidebar assets. --}}
        @include('components.topbar')
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
