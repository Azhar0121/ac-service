<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | CoolBreeze AC Service</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('css/about.css') }}">

    <link rel="stylesheet" href="{{ asset('css/services.css') }}">

    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

</head>

<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main>

        @yield('content')

    </main>

        {{-- Footer --}}
    @include('partials.footer')

    {{-- Back To Top --}}
    <button class="back-to-top" id="backTop">

        <i class="bi bi-arrow-up"></i>

    </button>

    {{-- Floating WhatsApp --}}
    <a href="https://wa.me/6281234567890"
        class="whatsapp-float"
        target="_blank"
        aria-label="WhatsApp">

        <i class="bi bi-whatsapp"></i>

    </a>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript --}}
    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>