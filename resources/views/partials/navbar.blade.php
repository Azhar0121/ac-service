<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold fs-4 text-primary" href="{{ route('home') }}">
            CoolBreeze AC Service
        </a>

        <!-- Toggle Mobile -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                        href="{{ route('about') }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services*') ? 'active' : '' }}"
                        href="{{ route('services') }}">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">
                        Kontak
                    </a>
                </li>

            </ul>

            @guest

                <a href="{{ route('login') }}" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </a>

            @endguest

            @auth

                <div class="d-flex align-items-center gap-2">

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                            class="btn btn-outline-primary rounded-3">

                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard

                        </a>

                    @else

                        <a href="{{ route('user.dashboard') }}"
                            class="btn btn-outline-primary rounded-3">

                            <i class="bi bi-person-circle me-1"></i>
                            Dashboard

                        </a>

                    @endif

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-danger rounded-3">

                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout

                        </button>

                    </form>

                </div>

            @endauth

        </div>

    </div>
</nav>