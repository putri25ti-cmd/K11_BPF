@extends('layouts.admin.app')

@section('title', 'Data Pesanan')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                    <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="card-title">Daftar Pesanan Masuk</h3>
                                </div>
                                <div class="col text-end">
                                    <a href="{{ route('pesanan.create') }}" class="btn btn-sm text-white shadow-sm"
                                        style="background-color: #14B8A6; border-color: #14B8A6;">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan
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
                                                <td>{{ $item->pelanggan->user->name ?? ($item->pelanggan->nama ?? '-') }}
                                                </td>
                                                <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                                                <td>{{ $item->jumlah }}</td>
                                                <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                                <td>
                                                    @if ($item->status_pesanan == 'Selesai')
                                                        <span class="badge bg-success">Selesai</span>
                                                    @elseif ($item->status_pesanan == 'Diproses')
                                                        <span class="badge bg-info text-dark">Diproses</span>
                                                    @elseif ($item->status_pesanan == 'Dibatalkan')
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                    @else
                                                        <span
                                                            class="badge bg-warning text-dark">{{ $item->status_pesanan ?? 'Pending' }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <!-- Tombol Edit (Pensil) -->
                                                    <a href="{{ route('pesanan.edit', $item->id) }}"
                                                        class="btn btn-outline-secondary btn-sm" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <!-- Tombol Hapus -->
                                                    <form action="{{ route('pesanan.destroy', $item->id) }}" method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus data pesanan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                            title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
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
@endsection
