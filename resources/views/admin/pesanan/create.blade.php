<!doctype html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Tambah Pesanan</title>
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

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('produk.index') }}" class="brand-link">
                    <img src="{{ asset('assets-admin/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">AdminLTE 4</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Main navigation">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="nav-icon bi bi-speedometer"></i>
                                <p>Dasbor</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/pelanggan" class="nav-link"><i class="nav-icon bi bi-people"></i>
                                <p>Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('produk.index') }}" class="nav-link"><i
                                    class="nav-icon bi bi-box-seam"></i>
                                <p>Produk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pesanan.index') }}" class="nav-link active"><i
                                    class="nav-icon bi bi-cart-check"></i>
                                <p>Pesanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('servis.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-tools"></i>
                                <p>Servis HP</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('servis.index') }}" class="nav-link">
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
                            <h1 class="mb-0 fs-3">Tambah Pesanan</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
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
                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">Form Data Pesanan Baru</h3>
                                </div>
                                <form action="{{ route('pesanan.store') }}" method="POST">
                                    @csrf
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="kode_pesanan" class="form-label">Kode Pesanan</label>
                                            <input type="text" class="form-control" id="kode_pesanan"
                                                name="kode_pesanan" placeholder="Contoh: TRX-001" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                            <select name="pelanggan_id" id="pelanggan_id" class="form-select"
                                                required>
                                                <option value="">-- Pilih Pelanggan --</option>
                                                @foreach ($pelanggan as $p)
                                                    <option value="{{ $p->id }}">
                                                        {{ $p->user->name ?? ($p->nama ?? 'Pelanggan #' . $p->id) }}
                                                        ({{ $p->nomor_hp ?? '-' }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="produk_id" class="form-label">Produk Dipesan</label>
                                            <select name="produk_id" id="produk_id" class="form-select" required>
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($produk as $pr)
                                                    <option value="{{ $pr->id }}">{{ $pr->nama_produk }} (Rp
                                                        {{ number_format($pr->harga, 0, ',', '.') }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="jumlah" name="jumlah"
                                                placeholder="Masukkan jumlah pembelian" min="1" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                                            <input type="number" class="form-control" id="total_harga"
                                                name="total_harga" placeholder="Masukkan total harga" required>
                                        </div>

                                        <!-- Tambahkan field status_pesanan agar lolos validasi store() -->
                                        <div class="mb-3">
                                            <label for="status_pesanan" class="form-label">Status Pesanan</label>
                                            <select name="status_pesanan" id="status_pesanan" class="form-select"
                                                required>
                                                <option value="Pending">Pending</option>
                                                <option value="Diproses">Diproses</option>
                                                <option value="Selesai">Selesai</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                                        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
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
