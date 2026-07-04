<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Admin Panel')
    </title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- Admin CSS --}}
    <link rel="stylesheet"
        href="{{ asset('css/admin.css') }}">

</head>

<body>

<div class="admin-wrapper">

    @include('partials.admin-sidebar')

    <div class="main-content">

        @include('partials.admin-navbar')

        <main class="content">

            @yield('content')

        </main>

        @include('partials.admin-footer')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/admin.js') }}"></script>

</body>

</html>