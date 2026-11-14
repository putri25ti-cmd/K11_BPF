@extends('layouts.admin.app')

@section('title', 'Tambah Pesanan')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Tambah Pesanan</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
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
                            <h3 class="card-title">Form Data Pesanan Baru</h3>
                        </div>
                        <form action="{{ route('pesanan.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="kode_pesanan" class="form-label">Kode Pesanan</label>
                                    <input type="text" class="form-control" id="kode_pesanan" name="kode_pesanan"
                                        placeholder="Contoh: TRX-001" required>
                                </div>

                                <div class="mb-3">
                                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                    <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($pelanggan as $p)
                                            <option value="{{ $p->id }}">
                                                {{ $p->user->name ?? ($p->nama ?? 'Pelanggan #' . $p->id) }}
                                                ({{ $p->nomor_hp ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="produk_id" class="form-label">Produk Dipesan</label>
                                    <select name="produk_id" id="produk_id" class="form-select" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($produk as $pr)
                                            <option value="{{ $pr->id }}">{{ $pr->nama_produk }} (Rp
                                                {{ number_format($pr->harga, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah"
                                        placeholder="Masukkan jumlah pembelian" min="1" required>
                                </div>

                                <div class="mb-3">
                                    <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                                    <input type="number" class="form-control" id="total_harga" name="total_harga"
                                        placeholder="Masukkan total harga" required>
                                </div>

                                <div class="mb-3">
                                    <label for="status_pesanan" class="form-label">Status Pesanan</label>
                                    <select name="status_pesanan" id="status_pesanan" class="form-select" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Diproses">Diproses</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- Tombol Simpan Pesanan Hijau Toska -->
                                <button type="submit" class="btn text-white shadow-sm"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">Simpan Pesanan</button>
                                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
