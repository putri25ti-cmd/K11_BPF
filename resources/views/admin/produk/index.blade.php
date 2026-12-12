@extends('layouts.admin.app')

@section('title', 'Data Produk')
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
                    <h1 class="mb-0 fs-3">Produk</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Produk</li>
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
                                    <h3 class="card-title">Daftar Produk</h3>
                                </div>
                                <div class="col-12 col-md-8">
                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                        <div class="input-group input-group-sm w-auto">
                                            <span class="input-group-text">
                                                <i class="bi bi-search" aria-hidden="true"></i>
                                            </span>
                                            <input type="search" id="product-search" class="form-control"
                                                placeholder="Cari produk" aria-label="Cari produk" style="width: 180px" />
                                        </div>
                                        <a href="{{ route('produk.create') }}" class="btn btn-sm text-white shadow-sm"
                                            style="background-color: #14B8A6; border-color: #14B8A6;">
                                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                            Tambah Produk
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
                                            <th>Foto</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Deskripsi</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data_produk as $produk)
                                            @php
                                                $fotoSrc = '';
                                                if (!empty($produk->foto)) {
                                                    $pathFoto = ltrim($produk->foto, '/');
                                                    if (str_starts_with($pathFoto, 'http')) {
                                                        $fotoSrc = $pathFoto;
                                                    } elseif (str_starts_with($pathFoto, 'assets-admin/')) {
                                                        $fotoSrc = asset($pathFoto);
                                                    } else {
                                                        $pathStorage = str_starts_with($pathFoto, 'produk/')
                                                            ? $pathFoto
                                                            : 'produk/' . $pathFoto;
                                                        $fotoSrc = asset('storage/' . $pathStorage);
                                                    }
                                                }

                                                $badgeKategori = match ($produk->kategori) {
                                                    'Casing & Pelindung' => 'background-color: #0ea5e9; color: #ffffff;',
                                                    'Charger & Kabel' => 'background-color: #14b8a6; color: #ffffff;',
                                                    'Sparepart' => 'background-color: #f59e0b; color: #ffffff;',
                                                    'Audio & Lainnya' => 'background-color: #6366f1; color: #ffffff;',
                                                    default => 'background-color: #64748b; color: #ffffff;',
                                                };
                                            @endphp
                                            <tr>
                                                <td>{{ $data_produk->firstItem() + $loop->index }}</td>
                                                <td>
                                                    @if ($fotoSrc)
                                                        <img src="{{ $fotoSrc }}"
                                                            alt="{{ $produk->nama_produk }}" class="img-thumbnail"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <span class="badge text-bg-secondary">No Foto</span>
                                                    @endif
                                                </td>
                                                <td>{{ $produk->nama_produk }}</td>
                                                <td>
                                                    <span class="badge rounded-2 px-3 py-1 fw-semibold"
                                                        style="{{ $badgeKategori }}">
                                                        {{ $produk->kategori }}
                                                    </span>
                                                </td>
                                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                                <td>
                                                    @if ($produk->stok > 0)
                                                        <span class="badge text-bg-success">{{ $produk->stok }}</span>
                                                    @else
                                                        <span class="badge text-bg-danger">Habis (0)</span>
                                                    @endif
                                                </td>
                                                <td style="max-width: 240px;">
                                                    @if (!empty($produk->deskripsi))
                                                        <span class="text-muted small d-inline-block text-truncate"
                                                            style="max-width: 220px;" title="{{ $produk->deskripsi }}">
                                                            {{ $produk->deskripsi }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted fst-italic small">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('produk.edit', $produk->id) }}"
                                                        class="btn btn-outline-secondary btn-sm" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('produk.destroy', $produk->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data produk ini?')">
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
                                                <td colspan="8" class="text-center py-4 text-muted">
                                                    Belum ada data produk yang ditambahkan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $data_produk->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
