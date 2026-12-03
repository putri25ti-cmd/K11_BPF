@extends('layouts.admin.app')

@section('title', 'Antrean Prioritas')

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
            <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                <div class="card-header d-flex align-items-center justify-content-between gap-2">
                    <h3 class="card-title mb-0 w-auto">Daftar Antrean Prioritas</h3>
                    <span class="badge bg-warning text-dark ms-auto">Jalur Prioritas</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Urutan</th>
                                    <th class="text-nowrap">Nomor Tiket</th>
                                    <th class="text-nowrap">Informasi Pelanggan</th>
                                    <th>Keluhan Kerusakan</th>
                                    <th class="text-nowrap">Tingkat Prioritas</th>
                                    <th class="text-nowrap">Estimasi Biaya</th>
                                    <th class="text-nowrap">Total Biaya</th>
                                    <th class="text-nowrap">Status</th>
                                    <th class="text-end text-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($antreanPrioritas as $item)
                                    @php
                                        $srv = $item->servis;
                                        $biaya = (float) ($srv->total_biaya ?? 0);
                                        $statusKonf = $srv->status_konfirmasi_biaya ?? null;
                                        $rawCatatan = (string) ($srv->catatan_biaya ?? '');

                                        if (str_contains($rawCatatan, '||')) {
                                            [$catatanKomponen, $rentangTeks] = explode('||', $rawCatatan, 2);
                                        } elseif (str_contains($rawCatatan, ' — ')) {
                                            [$rentangTeks, $catatanKomponen] = explode(' — ', $rawCatatan, 2);
                                        } else {
                                            $catatanKomponen = '';
                                            $rentangTeks = $rawCatatan;
                                        }

                                        $catatanKomponen = trim($catatanKomponen);
                                        $rentangTeks = trim($rentangTeks);
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">#{{ $item->urutan_prioritas }}</td>
                                        <td class="fw-bold text-nowrap">{{ $srv->nomor_tiket ?? '-' }}</td>
                                        <td class="text-nowrap">
                                            <div class="fw-semibold">{{ $srv->pelanggan->user->name ?? '-' }}</div>
                                            <div class="text-muted small">
                                                <i class="bi bi-telephone me-1"></i>{{ $srv->pelanggan->nomor_hp ?? '-' }}
                                            </div>
                                        </td>
                                        <td style="max-width: 240px; word-break: break-word;">
                                            {{ $srv->keluhan_kerusakan ?? '-' }}
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($item->status_prioritas === 'Prioritas Tinggi')
                                                <span class="badge bg-danger">Prioritas Tinggi</span>
                                            @else
                                                <span class="badge bg-success">Prioritas Rendah</span>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($catatanKomponen !== '')
                                                <div class="text-muted small mb-0.5" style="white-space: normal; max-width: 200px;">
                                                    {{ $catatanKomponen }}
                                                </div>
                                            @endif

                                            @if ($rentangTeks !== '')
                                                <div class="fw-semibold">{{ $rentangTeks }}</div>
                                            @else
                                                <div class="text-muted">0</div>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($biaya > 0)
                                                <div class="fw-bold text-success">Rp {{ number_format($biaya, 0, ',', '.') }}</div>
                                            @else
                                                <div class="text-muted">-</div>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($statusKonf === 'Menunggu Konfirmasi')
                                                <span class="badge text-white" style="background-color: #d97706 !important; color: #ffffff !important;"> Menunggu Konfirmasi </span>
                                            @elseif ($statusKonf === 'Disetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($statusKonf === 'Ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEstimasiBiaya{{ $item->id }}">
                                                    <i class="bi bi-cash-coin me-1"></i> Edit Biaya
                                                </button>

                                                <button type="button" class="btn btn-sm text-white"
                                                    style="background-color: #14B8A6; border-color: #14B8A6;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalSelesaiPrioritas{{ $item->id }}">
                                                    <i class="bi bi-check-circle me-1"></i> Selesai
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            Tidak ada tiket dalam antrean prioritas.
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

    @foreach ($antreanPrioritas as $item)
        @php
            $srv = $item->servis;
            $rawModalCatatan = (string) ($srv->catatan_biaya ?? '');
            if (str_contains($rawModalCatatan, '||')) {
                [$modalCatatan, $modalRentang] = explode('||', $rawModalCatatan, 2);
            } elseif (str_contains($rawModalCatatan, ' — ')) {
                [$modalRentang, $modalCatatan] = explode(' — ', $rawModalCatatan, 2);
            } else {
                $modalCatatan = '';
                $modalRentang = $rawModalCatatan;
            }
        @endphp

        <form id="formKeluarkan{{ $item->id }}"
            action="{{ route('antrean-prioritas.destroy', $item->id) }}"
            method="POST"
            onsubmit="return confirm('Keluarkan tiket ini dari antrean prioritas?')">
            @csrf
            @method('DELETE')
        </form>

        <!-- Modal Edit Biaya -->
        <div class="modal fade" id="modalEstimasiBiaya{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-top: 4px solid #14B8A6;">
                    <form action="{{ route('antrean-prioritas.update-estimasi', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Estimasi Biaya — {{ $srv->nomor_tiket ?? '-' }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Estimasi Biaya (Rp) *</label>
                                <input type="text" name="estimasi_biaya" class="form-control" maxlength="100" required
                                    value="{{ trim($modalRentang) !== '' ? trim($modalRentang) : '0' }}"
                                    placeholder="Contoh: 500.000 - 800.000, 250.000, atau 0">
                                <div class="form-text">Wajib diisi. Jika tidak ada biaya, tulis <strong>0</strong>. Boleh satu nominal atau rentang pakai tanda hubung (-).</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Total Biaya (Rp)</label>
                                <input type="text" name="total_biaya" class="form-control input-rupiah" inputmode="numeric"
                                    value="{{ ($srv->total_biaya ?? 0) > 0 ? number_format((float) $srv->total_biaya, 0, ',', '.') : '' }}"
                                    placeholder="Contoh: 900.000 atau 900.000.000">
                                <div class="form-text">Boleh ketik angka biasa atau pakai titik ribuan. Jika dikosongkan, otomatis diambil dari angka tertinggi Estimasi Biaya.</div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Catatan Tambahan Komponen (Opsional)</label>
                                <input type="text" name="catatan_biaya" class="form-control" maxlength="255"
                                    value="{{ trim($modalCatatan) }}"
                                    placeholder="Contoh: Penambahan baterai">
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between align-items-center">
                            <button type="submit" form="formKeluarkan{{ $item->id }}"
                                class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i> Keluarkan dari Prioritas
                            </button>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm text-white"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">
                                    Kirim ke Pelanggan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Selesaikan Pengerjaan -->
        <div class="modal fade" id="modalSelesaiPrioritas{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-top: 4px solid #14B8A6;">
                    <form action="{{ route('antrean-prioritas.selesai', $item->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Selesaikan Pengerjaan — {{ $srv->nomor_tiket ?? '-' }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Servis Selanjutnya</label>
                                <select name="status_servis" class="form-select" required>
                                    <option value="Siap Diambil" selected>Siap Diambil</option>
                                    <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Total Biaya (Rp)</label>
                                <input type="text" name="total_biaya" class="form-control input-rupiah" inputmode="numeric"
                                    value="{{ ($srv->total_biaya ?? 0) > 0 ? number_format((float) $srv->total_biaya, 0, ',', '.') : '0' }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Status Pembayaran</label>
                                <select name="status_pembayaran" class="form-select" required>
                                    <option value="Belum Lunas" {{ ($srv->status_pembayaran ?? '') === 'Belum Lunas' ? 'selected' : '' }}>
                                        Belum Lunas
                                    </option>
                                    <option value="Bayar Saat Pengambilan" {{ ($srv->status_pembayaran ?? '') === 'Bayar Saat Pengambilan' ? 'selected' : '' }}>
                                        Bayar Saat Pengambilan
                                    </option>
                                    <option value="Lunas" {{ ($srv->status_pembayaran ?? '') === 'Lunas' ? 'selected' : '' }}>
                                        Lunas
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between align-items-center">
                            <button type="submit" form="formKeluarkan{{ $item->id }}"
                                class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i> Keluarkan dari Prioritas
                            </button>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm text-white"
                                    style="background-color: #14B8A6; border-color: #14B8A6;">
                                    Simpan & Pindahkan ke Servis
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formatRibuan = (val) => {
                const digits = (val || '').replace(/\D+/g, '');
                if (!digits) return '';
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            };

            document.querySelectorAll('.input-rupiah').forEach((input) => {
                input.addEventListener('input', function () {
                    this.value = formatRibuan(this.value);
                });

                const form = input.closest('form');
                if (form) {
                    form.addEventListener('submit', function () {
                        input.value = (input.value || '').replace(/\D+/g, '');
                    });
                }
            });
        });
    </script>
@endsection
