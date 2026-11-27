<nav class="app-header navbar navbar-expand bg-body border-bottom">
    <div class="container-fluid">
        <!-- Bagian Kiri (Sidebar Toggle) -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <!-- Bagian Kanan (User Menu) -->
        <ul class="navbar-nav ms-auto">
            <!-- Hapus class 'user-menu' di sini, ganti jadi dropdown standar -->
            <li class="nav-item dropdown">

                <!-- Tombol Dropdown -->
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown">
                    <!-- Avatar Profil -->
                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary rounded-circle border flex-shrink-0"
                        style="width: 32px; height: 32px;">
                        <i class="bi bi-person-fill" style="font-size: 18px;"></i>
                    </div>

                    <!-- Informasi User -->
                    <div class="d-flex flex-column text-start d-none d-md-flex">
                        <span class="fw-bold text-dark lh-1" style="font-size: 0.9rem;">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-secondary mt-1" style="font-size: 0.75rem; text-transform: capitalize;">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </a>

                <!-- Dropdown Menu (Hapus class user-footer di bawahnya) -->
                <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="min-width: 120px !important;">
                    <li>
                        <form method="POST" action="{{ route('auth.logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>

            </li>
        </ul>
    </div>
</nav>
