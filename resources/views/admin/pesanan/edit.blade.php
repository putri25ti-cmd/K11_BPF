@extends('layouts.admin.app')

@section('title', 'Edit Pesanan')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Pesanan</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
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
                            <h3 class="card-title">Form Edit Data Pesanan</h3>
                        </div>
                        <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kode_pesanan" class="form-label">Kode Pesanan</label>
                                        <input type="text" class="form-control bg-light" id="kode_pesanan"
                                            name="kode_pesanan" value="{{ old('kode_pesanan', $pesanan->kode_pesanan) }}"
                                            readonly required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="status_pesanan" class="form-label">Status Pesanan</label>
                                        <select name="status_pesanan" id="status_pesanan" class="form-select" required>
                                            <option value="Pending"
                                                {{ old('status_pesanan', $pesanan->status_pesanan) == 'Pending' ? 'selected' : '' }}>
                                                Pending (Menunggu Diambil)
                                            </option>
                                            <option value="Diproses"
                                                {{ old('status_pesanan', $pesanan->status_pesanan) == 'Diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>
                                            <option value="Selesai"
                                                {{ old('status_pesanan', $pesanan->status_pesanan) == 'Selesai' ? 'selected' : '' }}>
                                                Selesai (Sudah Dibayar & Diambil)
                                            </option>
                                            <option value="Dibatalkan"
                                                {{ old('status_pesanan', $pesanan->status_pesanan) == 'Dibatalkan' ? 'selected' : '' }}>
                                                Dibatalkan
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                    <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($pelanggan as $p)
                                            <option value="{{ $p->id }}"
                                                {{ old('pelanggan_id', $pesanan->pelanggan_id) == $p->id ? 'selected' : '' }}>
                                                {{ $p->user->name ?? ($p->nama ?? 'Pelanggan #' . $p->id) }}
                                                ({{ $p->nomor_hp ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="produk_id" class="form-label">Produk Dipesan</label>
                                        <select name="produk_id" id="produk_id" class="form-select" required>
                                            @foreach ($produk as $pr)
                                                <option value="{{ $pr->id }}" data-harga="{{ $pr->harga }}"
                                                    {{ old('produk_id', $pesanan->produk_id) == $pr->id ? 'selected' : '' }}>
                                                    {{ $pr->nama_produk }} (Rp {{ number_format($pr->harga, 0, ',', '.') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="jumlah" class="form-label">Jumlah</label>
                                        <input type="number" class="form-control" id="jumlah" name="jumlah"
                                            value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" required>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                                        <input type="number" class="form-control" id="total_harga" name="total_harga"
                                            value="{{ old('total_harga', (int) $pesanan->total_harga) }}" required>
                                    </div>
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Perbarui Pesanan</button>
                                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const produkSelect = document.getElementById('produk_id');
            const jumlahInput = document.getElementById('jumlah');
            const totalInput = document.getElementById('total_harga');

            function hitungTotal() {
                const selectedOption = produkSelect.options[produkSelect.selectedIndex];
                const harga = parseInt(selectedOption?.getAttribute('data-harga') || 0, 10);
                const jumlah = Math.max(1, parseInt(jumlahInput.value || 1, 10));
                totalInput.value = harga * jumlah;
            }

            produkSelect.addEventListener('change', hitungTotal);
            jumlahInput.addEventListener('input', hitungTotal);
        });
    </script>
@endsection
