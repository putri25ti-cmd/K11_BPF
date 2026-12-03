@extends('layouts.admin.app')

@section('title', 'Servis HP')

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
                    <h1 class="mb-0 fs-3">Servis HP</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Servis HP</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            {{-- KOTAK ATAS: DAFTAR PENGAJUAN SERVIS MASUK --}}
            <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Daftar Pengajuan Servis Masuk</h3>
                        <a href="{{ route('servis.create') }}" class="btn btn-sm text-white"
                            style="background-color: #14B8A6; border-color: #14B8A6;">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Servis Masuk
                        </a>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th class="text-nowrap">Nomor Tiket</th>
                                    <th class="text-nowrap">Informasi Pelanggan</th>
                                    <th>Keluhan Kerusakan</th>
                                    <th class="text-nowrap">Status Servis</th>
                                    <th class="text-nowrap">Tingkat Prioritas</th>
                                    <th class="text-end text-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @forelse ($data_servis as $srv)
                                    @if (
                                        !in_array($srv->status_servis, [
                                            'Sedang Dikerjakan',
                                            'Siap Diambil',
                                            'Selesai',
                                            'Diambil',
                                            'Ditolak',
                                            'Antre Prioritas',
                                        ]))
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td class="fw-bold text-nowrap">{{ $srv->nomor_tiket }}</td>
                                            <td class="text-nowrap">
                                                <div class="fw-semibold">{{ $srv->pelanggan->user->name ?? '-' }}</div>
                                                <div class="text-muted small">
                                                    <i
                                                        class="bi bi-telephone me-1"></i>{{ $srv->pelanggan->nomor_hp ?? '-' }}
                                                </div>
                                            </td>
                                            <td style="max-width: 260px; word-break: break-word;">
                                                {{ $srv->keluhan_kerusakan }}
                                            </td>
                                            <td class="text-nowrap">
                                                <span class="badge text-white fw-semibold"
                                                    style="background-color: #d97706 !important; color: #ffffff !important;">
                                                    {{ $srv->status_servis }}
                                                </span>
                                            </td>
                                            <td class="text-nowrap">
                                                <select name="status_prioritas" form="form-terima-{{ $srv->id }}"
                                                    onchange="ubahWarnaPrioritas(this)"
                                                    class="form-select form-select-sm fw-semibold border-secondary-subtle text-dark bg-white"
                                                    style="width: 155px; border-radius: 8px;" required>
                                                    <option value="" disabled selected>Pilih Prioritas...</option>
                                                    <option value="Prioritas Tinggi">Prioritas Tinggi</option>
                                                    <option value="Prioritas Rendah">Prioritas Rendah</option>
                                                </select>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <form id="form-terima-{{ $srv->id }}"
                                                        action="{{ route('antrean-prioritas.terima', $srv->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm text-white"
                                                            style="background-color: #14B8A6; border-color: #14B8A6;">
                                                            <i class="bi bi-arrow-up-circle me-1"></i> Terima
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('antrean-prioritas.tolak', $srv->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Tolak pengajuan servis ini? Status di sisi pelanggan akan berubah menjadi Ditolak.')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada pengajuan servis masuk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- KOTAK BAWAH: STATUS SERVIS & PEMBAYARAN --}}
            @php
                $servisDiproses = $data_servis->whereIn('status_servis', ['Sedang Dikerjakan', 'Siap Diambil']);
            @endphp

            <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Status Servis & Pembayaran</h3>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th class="text-nowrap">Nomor Tiket</th>
                                    <th class="text-nowrap">Informasi Pelanggan</th>
                                    <th class="text-nowrap">Status Servis</th>
                                    <th class="text-nowrap">Total Biaya</th>
                                    <th class="text-nowrap">Status Pembayaran</th>
                                    <th class="text-end text-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $noProses = 1; @endphp
                                @forelse ($servisDiproses as $srv)
                                    @php
                                        $statusBayar = $srv->status_pembayaran ?? 'Belum Lunas';
                                    @endphp
                                    <tr>
                                        <td>{{ $noProses++ }}</td>
                                        <td class="fw-bold text-nowrap">{{ $srv->nomor_tiket }}</td>
                                        <td class="text-nowrap">
                                            <div class="fw-semibold">{{ $srv->pelanggan->user->name ?? '-' }}</div>
                                            <div class="text-muted small">
                                                <i class="bi bi-telephone me-1"></i>{{ $srv->pelanggan->nomor_hp ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($srv->status_servis === 'Siap Diambil')
                                                <span class="badge bg-primary">Siap Diambil</span>
                                            @else
                                                <span class="badge bg-info text-dark">Sedang Dikerjakan</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold text-nowrap">
                                            Rp {{ number_format($srv->total_biaya ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($statusBayar === 'Lunas')
                                                <span class="badge bg-success">Lunas</span>
                                            @elseif ($statusBayar === 'Bayar Saat Pengambilan')
                                                <span class="badge text-white fw-semibold"
                                                    style="background-color: #d97706 !important; color: #ffffff !important;">
                                                    Bayar Saat Pengambilan
                                                </span>
                                            @else
                                                <span class="badge bg-danger">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditBiayaServis{{ $srv->id }}">
                                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                                </button>

                                                <form action="{{ route('servis.tandai-selesai', $srv->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Tandai servis ini sebagai Selesai? Tiket akan keluar dari daftar aktif ini.')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm text-white"
                                                        style="background-color: #14B8A6; border-color: #14B8A6;">
                                                        <i class="bi bi-check-lg me-1"></i> Selesai
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada servis yang sedang dikerjakan atau siap diambil.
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

    {{-- MODAL EDIT STATUS SERVIS, TOTAL BIAYA & PEMBAYARAN (DI LUAR TABEL) --}}
    @foreach ($servisDiproses as $srv)
        <div class="modal fade" id="modalEditBiayaServis{{ $srv->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-top: 4px solid #14B8A6;">
                    <form action="{{ route('servis.update-status-pembayaran', $srv->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Edit Pembayaran & Status — {{ $srv->nomor_tiket }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Servis</label>
                                <select name="status_servis" class="form-select" required>
                                    <option value="Sedang Dikerjakan"
                                        {{ ($srv->status_servis ?? '') === 'Sedang Dikerjakan' ? 'selected' : '' }}>
                                        Sedang Dikerjakan
                                    </option>
                                    <option value="Siap Diambil"
                                        {{ ($srv->status_servis ?? '') === 'Siap Diambil' ? 'selected' : '' }}>
                                        Siap Diambil
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Total Biaya (Rp)</label>
                                <input type="number" name="total_biaya" class="form-control" min="0"
                                    step="any" value="{{ $srv->total_biaya ?? 0 }}" required>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold">Status Pembayaran</label>
                                <select name="status_pembayaran" class="form-select" required>
                                    <option value="Belum Lunas"
                                        {{ ($srv->status_pembayaran ?? 'Belum Lunas') === 'Belum Lunas' ? 'selected' : '' }}>
                                        Belum Lunas
                                    </option>
                                    <option value="Bayar Saat Pengambilan"
                                        {{ ($srv->status_pembayaran ?? '') === 'Bayar Saat Pengambilan' ? 'selected' : '' }}>
                                        Bayar Saat Pengambilan
                                    </option>
                                    <option value="Lunas"
                                        {{ ($srv->status_pembayaran ?? '') === 'Lunas' ? 'selected' : '' }}>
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
                                <i class="bi bi-save me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function ubahWarnaPrioritas(selectEl) {
            selectEl.classList.remove(
                'border-secondary-subtle', 'text-dark', 'bg-white',
                'border-danger', 'text-danger', 'bg-danger-subtle',
                'border-success', 'text-success', 'bg-success-subtle'
            );

            if (selectEl.value === 'Prioritas Tinggi') {
                selectEl.classList.add('border-danger', 'text-danger', 'bg-danger-subtle');
            } else if (selectEl.value === 'Prioritas Rendah') {
                selectEl.classList.add('border-success', 'text-success', 'bg-success-subtle');
            } else {
                selectEl.classList.add('border-secondary-subtle', 'text-dark', 'bg-white');
            }
        }
    </script>
@endsection
