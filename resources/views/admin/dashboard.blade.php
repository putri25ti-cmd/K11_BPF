<!doctype html>
<html lang="id">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Dasbor Servis AsiaPhone</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#14B8A6" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

    <meta name="title" content="AdminLTE 4 | Dasbor Servis AsiaPhone" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="Dashboard AdminLTE 4 - AsiaPhone" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('assets-admin/css/adminlte.css') }}" />
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('assets-admin/img/user2-160x160.jpg') }}"
                                class="user-image rounded-circle shadow" alt="Foto Profil" />
                            <span class="d-none d-xl-inline">Admin Utama</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-footer">
                                <a href="#" class="btn btn-outline-danger float-end">Keluar</a>
                            </li>
                        </ul>
                    </li>
                    <!--end::User Menu Dropdown-->
                </ul>
            </div>
        </nav>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <aside class="app-sidebar shadow" style="background-color: #14B8A6 !important;" data-bs-theme="dark">
            <!-- Brand / Logo Sidebar -->
            <div class="sidebar-brand px-3 py-3" style="border-bottom: 2px solid rgba(255, 255, 255, 0.25);">
                <a href="{{ route('servis.index') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0"
                        style="width: 36px; height: 36px;">
                        <i class="bi bi-phone" style="font-size: 22px;"></i>
                    </div>
                    <span class="fw-bold text-white" style="font-size: 1.1rem;">
                        AsiaPhone
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Main navigation">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                        id="navigation">

                        <!-- Menu Aktif Dasbor -->
                        <li class="nav-item">
                            <a href="#" class="nav-link active shadow-sm"
                                style="background-color: #0f766e !important; color: white !important;">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dasbor</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/pelanggan" class="nav-link text-white">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Pelanggan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('produk.index') }}" class="nav-link text-white">
                                <i class="nav-icon bi bi-box-seam"></i>
                                <p>Produk</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pesanan.index') }}" class="nav-link text-white">
                                <i class="nav-icon bi bi-cart-check"></i>
                                <p>Pesanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('servis.index') }}" class="nav-link text-white">
                                <i class="nav-icon bi bi-tools"></i>
                                <p>Servis HP</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>
        <!--end::Sidebar-->

        <!--begin::App Main-->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Dasbor Utama</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dasbor</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <!-- 4 Kartu Statistik Ringkasan -->
                    <div class="row">
                        <!-- Kotak 1: Total Pesanan -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-primary shadow-sm mb-4" style="background-color: #14B8A6 !important; border-radius: 8px;">
                                <div class="inner p-3">
                                    <h3>{{ $jumlah_pesanan ?? 0 }}</h3>
                                    <p class="mb-0">Total Pesanan</p>
                                </div>
                                <div class="small-box-icon position-absolute end-0 top-0 p-3">
                                    <i class="bi bi-cart-check" style="font-size: 55px; opacity: 0.25;"></i>
                                </div>
                                <a href="{{ route('pesanan.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none" style="background: rgba(0,0,0,0.15);">
                                    Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Kotak 2: Total Produk -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-success shadow-sm mb-4" style="background-color: #0d9488 !important; border-radius: 8px;">
                                <div class="inner p-3">
                                    <h3>{{ $jumlah_produk ?? 0 }}</h3>
                                    <p class="mb-0">Katalog Produk</p>
                                </div>
                                <div class="small-box-icon position-absolute end-0 top-0 p-3">
                                    <i class="bi bi-box-seam" style="font-size: 55px; opacity: 0.25;"></i>
                                </div>
                                <a href="{{ route('produk.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none" style="background: rgba(0,0,0,0.15);">
                                    Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Kotak 3: Total Pelanggan -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-warning shadow-sm mb-4" style="background-color: #0f766e !important; color: white !important; border-radius: 8px;">
                                <div class="inner p-3">
                                    <h3>{{ $jumlah_pelanggan ?? 0 }}</h3>
                                    <p class="mb-0">Total Pelanggan</p>
                                </div>
                                <div class="small-box-icon position-absolute end-0 top-0 p-3">
                                    <i class="bi bi-people" style="font-size: 55px; opacity: 0.25;"></i>
                                </div>
                                <a href="/pelanggan" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none" style="background: rgba(0,0,0,0.15);">
                                    Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Kotak 4: Servis HP Aktif -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-danger shadow-sm mb-4" style="background-color: #115e59 !important; border-radius: 8px;">
                                <div class="inner p-3">
                                    <h3>{{ $jumlah_servis ?? 0 }}</h3>
                                    <p class="mb-0">Servis HP Aktif</p>
                                </div>
                                <div class="small-box-icon position-absolute end-0 top-0 p-3">
                                    <i class="bi bi-tools" style="font-size: 55px; opacity: 0.25;"></i>
                                </div>
                                <a href="{{ route('servis.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none" style="background: rgba(0,0,0,0.15);">
                                    Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- /Akhir 4 Kartu Statistik -->

                    <!-- Sambutan & Informasi Sistem -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-outline mb-4 shadow-sm" style="border-top-color: #14B8A6;">
                                <div class="card-header">
                                    <h3 class="card-title fw-bold">Selamat Datang di Panel Admin AsiaPhone</h3>
                                </div>
                                <div class="card-body">
                                    <p class="text-secondary mb-1">Halo, <strong>Admin Utama</strong>! Gunakan panel navigasi di sebelah kiri untuk mengelola data operasional toko, mulai dari manajemen produk aksesoris, transaksi pesanan, data pelanggan, hingga tiket servis masuk.</p>
                                    <hr class="text-muted">
                                    <p class="mb-0 text-muted small">AsiaPhone Store Management System v1.0 &copy; 2026</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <!--end::App Main-->

        <!--begin::Footer-->
        <footer class="app-footer">
            <strong>
                Hak Cipta &copy; 2014-2026 <a href="#" class="text-decoration-none">AdminLTE.io</a>.
            </strong>
            Seluruh hak cipta dilindungi.
        </footer>
        <!--end::Footer-->
    </div>

    <!--begin::Script-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('assets-admin/js/adminlte.js') }}"></script>
</body>

</html>
