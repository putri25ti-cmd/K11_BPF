<!doctype html>
<html lang="id">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Pelanggan</title>

    <script>
        (() => {
            'use strict';
            const root = document.documentElement;

            if (root.getAttribute('data-lte-color-mode') === 'off') {
                return;
            }

            const STORAGE_KEY = 'lte-theme';
            let stored = null;
            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch {

            }

            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';
            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }
            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;
            if (resolved !== authored) {
                root.setAttribute('data-lte-theme-resolved', '');
            }
        })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

    <meta name="title" content="AdminLTE 4 | Pelanggan" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="Dashboard AdminLTE 4" />

    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="{{ asset('assets-admin/css/adminlte.css') }}" as="style" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
        integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo=" crossorigin="anonymous" media="print"
        onload="this.media = 'all'" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />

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
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                            aria-label="Toggle sidebar">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <form class="navbar-search d-none d-xl-block ms-3" role="search" action="#">
                    <label for="navbar-search-input" class="visually-hidden">Cari</label>
                    <div class="navbar-search-field">
                        <input type="search" id="navbar-search-input" name="q" class="form-control"
                            placeholder="Cari..." autocomplete="off" />
                        <button class="navbar-search-submit" type="submit" aria-label="Kirim pencarian">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav ms-auto">

                    <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('assets-admin/img/user2-160x160.jpg') }}"
                                class="user-image rounded-circle shadow" alt="Foto Profil" />
                            <span class="d-none d-xl-inline">Admin Utama</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img src="{{ asset('assets-admin/img/user2-160x160.jpg') }}"
                                    class="rounded-circle shadow" alt="Foto Profil" />
                                <p>
                                    Admin Utama - Pengembang Web
                                    <small>Anggota sejak Nov. 2023</small>
                                </p>
                            </li>
                            <li class="user-footer">
                                <a href="#" class="btn btn-outline-secondary">Profil</a>
                                <a href="#" class="btn btn-outline-danger float-end">Keluar</a>
                            </li>
                        </ul>
                    </li>
                    <!--end::User Menu Dropdown-->
                </ul>
            </div>
        </nav>
        <!--end::Header-->

        <!-- Sidebar Hijau Toska Penuh Senada -->
        <aside class="app-sidebar shadow" style="background-color: #14B8A6 !important;" data-bs-theme="dark">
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

                        <li class="nav-item">
                            <a href="#" class="nav-link text-white">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dasbor</p>
                            </a>
                        </li>

                        <!-- Menu Aktif Pelanggan -->
                        <li class="nav-item">
                            <a href="/pelanggan" class="nav-link active shadow-sm"
                                style="background-color: #0f766e !important; color: white !important;">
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

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Pelanggan</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Pelanggan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                                <div class="card-header">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-12 col-md-4">
                                            <h3 class="card-title">Daftar Pelanggan</h3>
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                <div class="input-group input-group-sm w-auto">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-search" aria-hidden="true"></i>
                                                    </span>
                                                    <input type="search" id="user-search" class="form-control"
                                                        placeholder="Cari pelanggan" aria-label="Cari pelanggan"
                                                        style="width: 180px" />
                                                </div>
                                                <a href="/pelanggan/create" class="btn btn-sm text-white shadow-sm" style="background-color: #14B8A6; border-color: #14B8A6;">
                                                    <i class="bi bi-person-plus-fill me-1" aria-hidden="true"> </i>
                                                    Tambah Pelanggan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Pelanggan</th>
                                                    <th>Email</th>
                                                    <th>Peran</th>
                                                    <th>No. HP</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($data_pelanggan as $p)
                                                    <tr>
                                                        <td>{{ $data_pelanggan->firstItem() + $loop->index }}</td>
                                                        <td>{{ $p->user->name ?? '-' }}</td>
                                                        <td>{{ $p->user->email ?? '-' }}</td>

                                                        <!-- Kolom Peran dengan Badge Dinamis -->
                                                        <td>
                                                            @php
                                                                $role = strtolower($p->role ?? ($p->user->role ?? 'pelanggan'));
                                                                $isAdmin = ($role == 'admin' || $role == 'administrator');
                                                            @endphp

                                                            <span class="badge {{ $isAdmin ? 'bg-primary' : 'bg-secondary' }}">
                                                                {{ $isAdmin ? 'Administrator' : 'Pelanggan' }}
                                                            </span>
                                                        </td>

                                                        <td>{{ $p->nomor_hp }}</td>
                                                        <td>
                                                            <span
                                                                class="badge {{ $p->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                                                {{ $p->status }}
                                                            </span>
                                                        </td>
                                                        <td class="text-end">
                                                            <a href="/pelanggan/{{ $p->id }}/edit"
                                                                class="btn btn-outline-secondary btn-sm"
                                                                title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <form action="/pelanggan/{{ $p->id }}"
                                                                method="POST" class="d-inline"
                                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    title="Hapus">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4 text-muted">
                                                            Belum ada data pelanggan yang ditambahkan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer clearfix">
                                    <div class="float-end">
                                        {{ $data_pelanggan->links() }}
                                    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <script src="{{ asset('assets-admin/js/adminlte.js') }}"></script>

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;
            if (
                sidebarWrapper &&
                globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <!--end::Script-->
</body>

</html>
