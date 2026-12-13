<!DOCTYPE html>
<html lang="id" class="@yield('html-class')">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Verkoop | Kantin Jurusan Kesehatan')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/whatsapp.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/typography.css') }}">
</head>

<body class="@yield('body-class')">
    <div id="header">
        @include('components.public.header')
    </div>

    <main>
        @yield('content')
    </main>

    <div id="footer">
        @include('components.public.footer')
    </div>

    <div id="whatsapp">
        @include('components.public.whatsapp')
    </div>

    <script src="{{ asset('assets/js/public.js') }}"></script>
    @stack('scripts')
</body>

</html>
