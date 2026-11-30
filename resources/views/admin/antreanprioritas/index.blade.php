@extends('layouts.admin.app')

@section('title', 'Antrean Prioritas Servis')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Antrean Prioritas Servis</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Antrean Prioritas</li>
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
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">Daftar Antrean Prioritas </h3>
                                <span class="badge text-bg-warning">Jalur Prioritas</span>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th class="text-nowrap" style="width: 75px;">Urutan</th>
                                            <th class="text-nowrap">Nomor Tiket</th>
                                            <th class="text-nowrap">Informasi Pelanggan</th>
                                            <th>Keluhan Kerusakan</th>
                                            <th class="text-nowrap">Tingkat Prioritas</th>
                                            <th class="text-end text-nowrap">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($antreanPrioritas as $item)
                                            <tr>
                                                <td class="fw-semibold text-dark text-nowrap">#{{ $item->urutan_prioritas }}
                                                </td>
                                                <td class="fw-bold text-nowrap">
                                                    {{ $item->servis->nomor_tiket ?? '-' }}
                                                    @if (($item->servis->status_servis ?? '') === 'Sedang Dikerjakan')
                                                        <div class="mt-1">
                                                            <span class="badge bg-info text-dark">Sedang Dikerjakan</span>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-nowrap">
                                                    <div class="fw-semibold">
                                                        {{ $item->servis->pelanggan->user->name ?? '-' }}</div>
                                                    <div class="text-muted small">
                                                        <i
                                                            class="bi bi-telephone me-1"></i>{{ $item->servis->pelanggan->nomor_hp ?? '-' }}
                                                    </div>
                                                </td>
                                                <td
                                                    style="max-width: 280px; overflow-wrap: anywhere; word-break: break-word;">
                                                    {{ $item->servis->keluhan_kerusakan ?? '-' }}
                                                </td>
                                                <td class="text-nowrap">
                                                    @if ($item->status_prioritas === 'Prioritas Tinggi')
                                                        <span class="badge bg-danger">Prioritas Tinggi</span>
                                                    @else
                                                        <span class="badge bg-success">Prioritas Rendah</span>
                                                    @endif
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        <button type="button" class="btn btn-sm text-white"
                                                            style="background-color: #14B8A6; border-color: #14B8A6;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalUpdateServis{{ $item->id }}">
                                                            <i class="bi bi-check-circle me-1"></i> Selesai
                                                        </button>

                                                        <form action="{{ route('antrean-prioritas.destroy', $item->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Keluarkan tiket ini dari antrean prioritas?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                title="Keluarkan dari Prioritas">
                                                                <i class="bi bi-x-circle me-1"></i> Keluarkan
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    Belum ada tiket di antrean prioritas.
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

    {{-- MODAL UPDATE STATUS SERVIS, TOTAL BIAYA & PEMBAYARAN (DI LUAR TABEL) --}}
    @foreach ($antreanPrioritas as $item)
        <div class="modal fade" id="modalUpdateServis{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-top: 4px solid #14B8A6;">
                    <form action="{{ route('antrean-prioritas.selesai', $item->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Update Servis — {{ $item->servis->nomor_tiket ?? '-' }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Servis</label>
                                <select name="status_servis" class="form-select" required>
                                    <option value="Sedang Dikerjakan"
                                        {{ ($item->servis->status_servis ?? '') === 'Sedang Dikerjakan' ? 'selected' : '' }}>
                                        Sedang Dikerjakan
                                    </option>
                                    <option value="Siap Diambil"
                                        {{ ($item->servis->status_servis ?? '') === 'Siap Diambil' ? 'selected' : '' }}>
                                        Siap Diambil
                                    </option>
                                </select>
                                <div class="form-text">
                                    Jika memilih <strong>Siap Diambil</strong>, tiket akan diperbarui statusnya dan selesai
                                    dari daftar antrean prioritas.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Total Biaya (Rp)</label>
                                <input type="number" name="total_biaya" class="form-control" min="0"
                                    step="any" value="{{ $item->servis->total_biaya ?? 0 }}"
                                    placeholder="Contoh: 150000" required>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold">Status Pembayaran</label>
                                <select name="status_pembayaran" class="form-select" required>
                                    <option value="Belum Lunas"
                                        {{ ($item->servis->status_pembayaran ?? '') === 'Belum Lunas' ? 'selected' : '' }}>
                                        Belum Lunas
                                    </option>
                                    <option value="Bayar Saat Pengambilan"
                                        {{ ($item->servis->status_pembayaran ?? '') === 'Bayar Saat Pengambilan' ? 'selected' : '' }}>
                                        Bayar Saat Pengambilan
                                    </option>
                                    <option value="Lunas"
                                        {{ ($item->servis->status_pembayaran ?? '') === 'Lunas' ? 'selected' : '' }}>
                                        Lunas
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm text-white"
                                style="background-color: #14B8A6; border-color: #14B8A6;">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
