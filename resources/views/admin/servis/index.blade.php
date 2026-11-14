@extends('layouts.admin.app')

@section('title', 'Data Servis')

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
                    <h1 class="mb-0 fs-3">Manajemen Servis HP</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Servis HP</li>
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
                                    <h3 class="card-title">Daftar Pengajuan Tiket Servis Masuk</h3>
                                </div>
                                <div class="col-12 col-md-8">
                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                        <a href="{{ route('servis.create') }}" class="btn btn-sm text-white shadow-sm"
                                            style="background-color: #14B8A6; border-color: #14B8A6;">
                                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                            Tambah Servis Masuk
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
                                            <th>Nomor Tiket</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Keluhan Kerusakan</th>
                                            <th>Status Servis</th>
                                            <th>Total Biaya</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data_servis as $servis)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $servis->nomor_tiket ?? 'SRV-' . $servis->id }}</strong>
                                                </td>

                                                <!-- Nama Pelanggan (Mendukung relasi user atau kolom nama) -->
                                                <td>{{ $servis->pelanggan->user->name ?? ($servis->pelanggan->nama ?? '-') }}
                                                </td>

                                                <!-- Keluhan Kerusakan (Sesuaikan dengan nama kolom database: keluhan_kerusakan) -->
                                                <td>{{ $servis->keluhan_kerusakan ?? '-' }}</td>

                                                <!-- Status Servis (Sesuaikan dengan nama kolom database: status_servis) -->
                                                <!-- Status Servis dengan Warna Dinamis -->
                                                <td>
                                                    @php
                                                        $status = $servis->status_servis ?? 'Proses';
                                                        $badgeColor = 'text-bg-secondary'; // Default abu-abu

                                                        if ($status == 'Menunggu Konfirmasi') {
                                                            $badgeColor = 'text-bg-warning text-dark'; // Kuning
                                                        } elseif ($status == 'Proses Pengecekan') {
                                                            $badgeColor = 'text-bg-info'; // Biru muda
                                                        } elseif ($status == 'Dalam Perbaikan') {
                                                            $badgeColor = 'text-bg-primary'; // Biru tua / Ungu
                                                        } elseif ($status == 'Selesai') {
                                                            $badgeColor = 'text-bg-success'; // Hijau
                                                        } elseif ($status == 'Diambil') {
                                                            $badgeColor = 'text-bg-dark'; // Hitam / Gelap
                                                        }
                                                    @endphp

                                                    <span class="badge {{ $badgeColor }}">{{ $status }}</span>
                                                </td>

                                                <td>Rp
                                                    {{ number_format($servis->total_biaya ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('servis.edit', $servis->id) }}"
                                                        class="btn btn-outline-secondary btn-sm" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('servis.destroy', $servis->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data servis ini?')">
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
                                                    Belum ada data servis masuk.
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
