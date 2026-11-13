<!doctype html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Edit Servis HP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('assets-admin/css/adminlte.css') }}" />
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i
                                class="bi bi-list"></i></a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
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
                </ul>
            </div>
        </nav>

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
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="#" class="nav-link text-white"><i class="nav-icon bi bi-speedometer"></i>
                                <p>Dasbor</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/pelanggan" class="nav-link text-white"><i class="nav-icon bi bi-people"></i>
                                <p>Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('produk.index') }}" class="nav-link text-white"><i
                                    class="nav-icon bi bi-box-seam"></i>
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
                            <a href="{{ route('servis.index') }}" class="nav-link active shadow-sm"
                                style="background-color: #0f766e !important; color: white !important;">
                                <i class="nav-icon bi bi-tools"></i>
                                <p>Servis HP</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Edit Servis HP</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('servis.index') }}">Servis HP</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-outline mb-4" style="border-top-color: #14B8A6;">
                                <div class="card-header">
                                    <h3 class="card-title">Form Perbarui Status & Data Servis</h3>
                                </div>
                                <form action="{{ route('servis.update', $servis->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="card-body">
                                        <!-- Pilih Pelanggan -->
                                        <div class="mb-3">
                                            <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                            <select class="form-control" id="pelanggan_id" name="pelanggan_id"
                                                required>
                                                <option value="">-- Pilih Pelanggan --</option>
                                                @foreach ($data_pelanggan as $p)
                                                    <option value="{{ $p->id }}"
                                                        {{ $servis->pelanggan_id == $p->id ? 'selected' : '' }}>
                                                        {{ $p->user->name ?? ($p->nama ?? 'Pelanggan #' . $p->id) }}
                                                        ({{ $p->nomor_hp ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Nomor Tiket (Readonly agar tidak sengaja terubah) -->
                                        <div class="mb-3">
                                            <label for="nomor_tiket" class="form-label">Nomor Tiket</label>
                                            <input type="text" class="form-control" id="nomor_tiket"
                                                name="nomor_tiket" value="{{ $servis->nomor_tiket }}" readonly>
                                        </div>

                                        <!-- Keluhan Kerusakan -->
                                        <div class="mb-3">
                                            <label for="keluhan_kerusakan" class="form-label">Keluhan
                                                Kerusakan</label>
                                            <textarea class="form-control" id="keluhan_kerusakan" name="keluhan_kerusakan" rows="3" required>{{ $servis->keluhan_kerusakan }}</textarea>
                                        </div>

                                        <!-- Status Servis -->
                                        <div class="mb-3">
                                            <label for="status_servis" class="form-label">Status Servis</label>
                                            <select class="form-control" id="status_servis" name="status_servis"
                                                required>
                                                <option value="Menunggu Konfirmasi"
                                                    {{ $servis->status_servis == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                                    Menunggu Konfirmasi</option>
                                                <option value="Proses Pengecekan"
                                                    {{ $servis->status_servis == 'Proses Pengecekan' ? 'selected' : '' }}>
                                                    Proses Pengecekan</option>
                                                <option value="Dalam Perbaikan"
                                                    {{ $servis->status_servis == 'Dalam Perbaikan' ? 'selected' : '' }}>
                                                    Dalam Perbaikan</option>
                                                <option value="Selesai"
                                                    {{ $servis->status_servis == 'Selesai' ? 'selected' : '' }}>Selesai
                                                </option>
                                                <option value="Diambil"
                                                    {{ $servis->status_servis == 'Diambil' ? 'selected' : '' }}>Diambil
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Total Biaya -->
                                        <div class="mb-3">
                                            <label for="total_biaya" class="form-label">Total Biaya (Rp)</label>
                                            <input type="number" class="form-control" id="total_biaya"
                                                name="total_biaya" value="{{ $servis->total_biaya }}" required>
                                        </div>

                                        <!-- Status Pembayaran -->
                                        <div class="mb-3">
                                            <label for="status_pembayaran" class="form-label">Status
                                                Pembayaran</label>
                                            <select class="form-control" id="status_pembayaran"
                                                name="status_pembayaran" required>
                                                <option value="Belum Lunas"
                                                    {{ $servis->status_pembayaran == 'Belum Lunas' ? 'selected' : '' }}>
                                                    Belum Lunas</option>
                                                <option value="Lunas"
                                                    {{ $servis->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Metode Pembayaran -->
                                        <div class="mb-3">
                                            <label for="metode_pembayaran" class="form-label">Metode
                                                Pembayaran</label>
                                            <input type="text" class="form-control" id="metode_pembayaran"
                                                name="metode_pembayaran" value="{{ $servis->metode_pembayaran }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <!-- Tombol Perbarui Data Servis Hijau Toska -->
                                        <button type="submit" class="btn text-white shadow-sm"
                                            style="background-color: #14B8A6; border-color: #14B8A6;">Perbarui Data
                                            Servis</button>
                                        <a href="{{ route('servis.index') }}" class="btn btn-secondary">Batal</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>Hak Cipta &copy; 2014-2026 AdminLTE.io.</strong> Seluruh hak cipta dilindungi.
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets-admin/js/adminlte.js') }}"></script>
</body>

</html>
