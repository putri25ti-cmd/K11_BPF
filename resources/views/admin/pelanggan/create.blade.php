@extends('layouts.admin.app')

@section('title', 'Tambah Pelanggan')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Tambah Pelanggan</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="/pelanggan">Pelanggan</a></li>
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
                            <h3 class="card-title">Form Data Pelanggan</h3>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi Kesalahan!</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form action="/pelanggan" method="POST">
                            @csrf
                            <div class="card-body">
                                <!-- Nama Lengkap (Masuk ke tabel users) -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') }}" placeholder="Masukkan nama pelanggan" required>
                                </div>

                                <!-- Nomor WhatsApp / Telepon (Masuk ke tabel pelanggan) -->
                                <div class="mb-3">
                                    <label for="nomor_hp" class="form-label">Nomor WhatsApp / Telepon</label>
                                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp"
                                        value="{{ old('nomor_hp') }}" placeholder="Contoh: 081234567890" required>
                                </div>


                                <!-- Alamat Email (Masuk ke tabel users) -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}"
                                        placeholder="contoh@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password (Masuk ke tabel users - Wajib untuk autentikasi login) -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password Sementara</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Minimal 6 karakter" required>
                                </div>

                                <!-- Peran / Role (Masuk ke tabel users) -->
                                <div class="mb-3">
                                    <label for="role" class="form-label">Peran</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="" disabled selected>Pilih peran...</option>
                                        <option value="pelanggan">Pelanggan</option>
                                        <option value="teknisi">Teknisi</option>
                                        <option value="karyawan">Karyawan</option>
                                    </select>
                                </div>

                                <!-- Status (Masuk ke tabel pelanggan) -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="Aktif" selected>Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- Tombol Simpan Data Hijau Toska -->
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Simpan Data</button>
                                <a href="/pelanggan" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
