
<nav class="navbar fg-2 bg-primary" data-bs-theme="dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="/mahasiswa">
            AJF Weekly
        </a>

        <div class="d-flex align-items-center gap-3">

            <!-- Nama Admin -->
            <span class="text-white">
                Halo, {{ auth()->user()->name }}
            </span>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>

            <!-- Tombol Drawer -->
            <button class="btn-icon navbar-toggler"
                type="button"
                data-bs-toggle="drawer"
                data-bs-target="#navbarLeftDrawer"
                aria-controls="navbarLeftDrawer"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

        </div>

        <!-- Menu Drawer -->
        <dialog class="drawer drawer-start"
            id="navbarLeftDrawer"
            aria-labelledby="navbarLeftDrawerLabel">

            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarLeftDrawerLabel">
                    Menu
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="drawer"
                    aria-label="Close">
                </button>
            </div>

            <div class="drawer-body">
                <ul class="navbar-nav me-auto mb-2 md:mb-0">

                    <li class="nav-item">
                        <a class="nav-link" href="/mahasiswa">
                            Data Mahasiswa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/tambahmahasiswa">
                            Tambah Mahasiswa
                        </a>
                    </li>

                </ul>
            </div>

        </dialog>

    </div>
</nav>
