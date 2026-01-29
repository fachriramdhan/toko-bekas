<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RachaEndless - Fashion Preloved Berkualitas')</title>
    <meta name="description" content="@yield('description', 'Toko fashion preloved dan barang bekas berkualitas dengan harga terjangkau')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">

    <!-- Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Bottom Navigation (Mobile) -->
    @include('components.bottom-nav')

    @stack('scripts')
</body>
</html>
