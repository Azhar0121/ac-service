<div class="sidebar">

    <div class="sidebar-header">

        <h4>CoolBreeze</h4>

        <small>Admin Panel</small>

    </div>

    <ul>

        <li>

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

        </li>

        <li>
            <a href="{{ route('admin.services.index') }}"
                class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i>
                Layanan
            </a>
        </li>

        <li>

            <a href="{{ route('admin.bookings.index') }}"
                class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-check"></i>

                Booking

            </a>

        </li>

        <li>

            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>

                Pelanggan

            </a>

        </li>

        <li>

            <a href="{{ route('admin.contacts.index') }}"
                class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">

                <i class="bi bi-envelope"></i>

                Kontak

            </a>

        </li>

    </ul>

</div>