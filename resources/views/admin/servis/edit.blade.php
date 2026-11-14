@extends('layouts.admin.app')

@section('title', 'Edit Servis')

@section('content')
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
                                    <select class="form-control" id="pelanggan_id" name="pelanggan_id" required>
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
                                    <input type="text" class="form-control" id="nomor_tiket" name="nomor_tiket"
                                        value="{{ $servis->nomor_tiket }}" readonly>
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
                                    <select class="form-control" id="status_servis" name="status_servis" required>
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
                                    <input type="number" class="form-control" id="total_biaya" name="total_biaya"
                                        value="{{ $servis->total_biaya }}" required>
                                </div>

                                <!-- Status Pembayaran -->
                                <div class="mb-3">
                                    <label for="status_pembayaran" class="form-label">Status
                                        Pembayaran</label>
                                    <select class="form-control" id="status_pembayaran" name="status_pembayaran" required>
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
                                        name="metode_pembayaran" value="{{ $servis->metode_pembayaran }}" required>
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
@endsection
