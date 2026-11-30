@extends('layouts.admin.app')

@section('title', 'Tambah Servis')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Tambah Servis Masuk</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('servis.index') }}">Servis HP</a></li>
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
                    <div class="card card-outline mb-4" style="border-top-color: #14B8A6;">
                        <div class="card-header">
                            <h3 class="card-title">Form Tiket Servis HP</h3>
                        </div>
                        <form action="{{ route('servis.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <!-- Pilih Pelanggan -->
                                <div class="mb-3">
                                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                    <select class="form-control" id="pelanggan_id" name="pelanggan_id" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($data_pelanggan as $pelanggan)
                                            <option value="{{ $pelanggan->id }}">
                                                {{ $pelanggan->nama ?? ($pelanggan->user->name ?? 'Pelanggan #' . $pelanggan->id) }}
                                                ({{ $pelanggan->nomor_hp ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Keluhan Kerusakan -->
                                <div class="mb-3">
                                    <label for="keluhan_kerusakan" class="form-label">Keluhan Kerusakan</label>
                                    <textarea class="form-control" id="keluhan_kerusakan" name="keluhan_kerusakan" rows="3"
                                        placeholder="Contoh: Layar LCD pecah dan baterai cepat habis" required></textarea>
                                </div>

                                <!-- Estimasi Total Biaya -->
                                <div class="mb-3">
                                    <label for="total_biaya" class="form-label">Estimasi Total Biaya (Rp)</label>
                                    <input type="number" class="form-control" id="total_biaya" name="total_biaya"
                                        placeholder="Masukkan perkiraan biaya servis" required>
                                </div>

                                <!-- Metode Pembayaran -->
                                <div class="mb-3">
                                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                                    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" required>
                                        <option value="">-- Pilih Metode Pembayaran --</option>
                                        <option value="Tunai">Tunai</option>
                                        <option value="Transfer">Transfer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- Tombol Simpan Tiket Hijau Toska -->
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Simpan Tiket</button>
                                <a href="{{ route('servis.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
