@extends('layouts.admin.app')

@section('title', 'Edit Produk')
@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Produk</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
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
                            <h3 class="card-title">Form Edit Data Produk</h3>
                        </div>
                        <form action="{{ route('produk.update', $produk->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="nama_produk" class="form-label">Nama Produk</label>
                                    <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                                        value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                                </div>

                                <!-- INPUT FOTO PRODUK (DENGAN PREVIEW FOTO LAMA) -->
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto Produk</label>
                                    @if ($produk->foto)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/produk/' . $produk->foto) }}" alt="Foto Produk"
                                                class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        </div>
                                    @endif
                                    <input type="file" class="form-control" id="foto" name="foto"
                                        accept="image/*">
                                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG,
                                        WEBP.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <input type="text" class="form-control" id="kategori" name="kategori"
                                        value="{{ old('kategori', $produk->kategori) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <input type="number" class="form-control" id="harga" name="harga"
                                        value="{{ old('harga', $produk->harga) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stok" name="stok"
                                        value="{{ old('stok', $produk->stok) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi Produk</label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                                        placeholder="Masukkan deskripsi, spesifikasi, atau detail produk">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- Tombol Perbarui Data Hijau Toska -->
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Perbarui Data</button>
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
