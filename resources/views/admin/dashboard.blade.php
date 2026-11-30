@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Dasbor Utama</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dasbor</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <!-- 5 Kartu Statistik Ringkasan -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
                <!-- Kotak 1: Total Pesanan -->
                <div class="col">
                    <div class="small-box text-bg-primary shadow-sm h-100 mb-0"
                        style="background-color: #14B8A6 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pesanan ?? 0 }}</h3>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-cart-check" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('pesanan.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 2: Katalog Produk -->
                <div class="col">
                    <div class="small-box text-bg-success shadow-sm h-100 mb-0"
                        style="background-color: #0d9488 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_produk ?? 0 }}</h3>
                            <p class="mb-0">Katalog Produk</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-box-seam" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('produk.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 3: Total Pelanggan -->
                <div class="col">
                    <div class="small-box text-bg-warning shadow-sm h-100 mb-0"
                        style="background-color: #0f766e !important; color: white !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pelanggan ?? 0 }}</h3>
                            <p class="mb-0">Total Pelanggan</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-people" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('pelanggan.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 4: Pengajuan Servis HP -->
                <div class="col">
                    <div class="small-box text-bg-info shadow-sm h-100 mb-0"
                        style="background-color: #0d6e6e !important; color: white !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pengajuan_servis ?? 0 }}</h3>
                            <p class="mb-0">Pengajuan Servis HP</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-clipboard-plus" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('servis.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 5: Servis HP Aktif -->
                <div class="col">
                    <div class="small-box text-bg-danger shadow-sm h-100 mb-0"
                        style="background-color: #115e59 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_servis ?? 0 }}</h3>
                            <p class="mb-0">Servis HP Aktif</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-tools" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('antrean-prioritas.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Akhir 5 Kartu Statistik -->

            <!-- Sambutan & Informasi Sistem -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline mb-4 shadow-sm" style="border-top-color: #14B8A6;">
                        <div class="card-header">
                            <h3 class="card-title fw-bold">Selamat Datang di Panel Admin AsiaPhone</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-secondary mb-1">Halo, <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>! Gunakan panel navigasi di
                                sebelah kiri untuk mengelola data operasional toko, mulai dari manajemen produk aksesoris,
                                transaksi pesanan, data pelanggan, hingga tiket servis masuk.</p>
                            <hr class="text-muted">
                            <p class="mb-0 text-muted small">AsiaPhone Store Management System v1.0 &copy; 2026</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
