@extends('layouts.admin.app')

@section('title', 'Edit Pelanggan')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Pelanggan</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="/pelanggan">Pelanggan</a></li>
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
                            <h3 class="card-title">Form Edit Data Pelanggan</h3>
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

                        <form action="/pelanggan/{{ $pelanggan->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <!-- Nama Lengkap (Dari relasi user) -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name', $pelanggan->user->name) }}"
                                        placeholder="Masukkan nama pelanggan" required>
                                </div>

                                <!-- Nomor WhatsApp / Telepon -->
                                <div class="mb-3">
                                    <label for="nomor_hp" class="form-label">Nomor WhatsApp / Telepon</label>
                                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp"
                                        value="{{ old('nomor_hp', $pelanggan->nomor_hp) }}"
                                        placeholder="Contoh: 081234567890" required>
                                </div>

                                <!-- Alamat Email (Dari relasi user) -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $pelanggan->user->email) }}"
                                        placeholder="contoh@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password (Opsional: dikosongkan jika tidak ingin diubah) -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password Baru (Opsional)</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Kosongkan jika tidak ingin mengubah password">
                                    <small class="text-muted">Isi hanya jika ingin mengganti password akun.</small>
                                </div>

                                <!-- Peran / Role -->
                                <div class="mb-3">
                                    <label for="role" class="form-label">Peran</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="pelanggan"
                                            {{ old('role', $pelanggan->user?->role) == 'pelanggan' ? 'selected' : '' }}>
                                            Pelanggan</option>
                                        <option value="teknisi"
                                            {{ old('role', $pelanggan->user?->role) == 'teknisi' ? 'selected' : '' }}>
                                            Teknisi</option>
                                        <option value="karyawan"
                                            {{ old('role', $pelanggan->user?->role) == 'karyawan' ? 'selected' : '' }}>
                                            Karyawan</option>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="Aktif"
                                            {{ old('status', $pelanggan->status) == 'Aktif' ? 'selected' : '' }}>Aktif
                                        </option>
                                        <option value="Nonaktif"
                                            {{ old('status', $pelanggan->status) == 'Nonaktif' ? 'selected' : '' }}>
                                            Nonaktif
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- Tombol Perbarui Data Hijau Toska -->
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Perbarui Data</button>
                                <a href="/pelanggan" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
@endsection
