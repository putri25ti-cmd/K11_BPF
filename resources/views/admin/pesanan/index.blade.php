<!doctype html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Data Pesanan</title>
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
                            <a href="{{ route('produk.index') }}" class="nav-link"><i class="nav-icon bi bi-box-seam"></i>
                                <p>Produk</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('pesanan.index') }}" class="nav-link active"><i class="nav-icon bi bi-cart-check"></i>
                                <p>Pesanan</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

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
                            <h1 class="mb-0 fs-3">Pesanan</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Pesanan</li>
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
                            <div class="card mb-4">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="card-title">Daftar Pesanan Masuk</h3>
                                        </div>
                                        <div class="col text-end">
                                            <a href="{{ route('pesanan.create') }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-plus-circle"></i> Tambah Pesanan
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode Pesanan</th>
                                                    <th>Nama Pelanggan</th>
                                                    <th>Produk Dipesan</th>
                                                    <th>Jumlah</th>
                                                    <th>Total Harga</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($pesanan as $index => $item)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td><strong>{{ $item->kode_pesanan }}</strong></td>
                                                        <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                                                        <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                                                        <td>{{ $item->jumlah }}</td>
                                                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                                        <td>
                                                            <span class="badge text-bg-secondary">{{ $item->status_pesanan }}</span>
                                                        </td>
                                                        <td class="text-end">
                                                            <!-- Form ganti status cepat -->
                                                            <form action="{{ route('pesanan.update', $item->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <select name="status_pesanan" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto me-1">
                                                                    <option value="Pending" {{ $item->status_pesanan == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                                    <option value="Diproses" {{ $item->status_pesanan == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                                                    <option value="Selesai" {{ $item->status_pesanan == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                                </select>
                                                            </form>

                                                            <!-- Tombol Hapus -->
                                                            <form action="{{ route('pesanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pesanan ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center py-4 text-muted">
                                                            Belum ada data pesanan yang ditambahkan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
