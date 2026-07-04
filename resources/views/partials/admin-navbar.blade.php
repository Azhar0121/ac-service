<nav class="navbar navbar-expand bg-white shadow-sm">

    <div class="container-fluid">

        <div>

            <h5 class="mb-0">

                Dashboard Administrator

            </h5>

        </div>

        <div class="d-flex align-items-center gap-3">

            <span>

                {{ auth()->user()->name }}

            </span>

            <form action="{{ route('logout') }}"
                method="POST">

                @csrf

                <button
                    class="btn btn-danger btn-sm">

                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>