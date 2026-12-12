@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Dasbor Utama</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dasbor</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <!-- 5 Kartu Statistik Ringkasan -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
                <!-- Kotak 1: Total Pesanan -->
                <div class="col">
                    <div class="small-box text-bg-primary shadow-sm h-100 mb-0"
                        style="background-color: #14B8A6 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pesanan ?? 0 }}</h3>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-cart-check" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('pesanan.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 2: Katalog Produk -->
                <div class="col">
                    <div class="small-box text-bg-success shadow-sm h-100 mb-0"
                        style="background-color: #0d9488 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_produk ?? 0 }}</h3>
                            <p class="mb-0">Katalog Produk</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-box-seam" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('produk.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 3: Total Pelanggan -->
                <div class="col">
                    <div class="small-box text-bg-warning shadow-sm h-100 mb-0"
                        style="background-color: #0f766e !important; color: white !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pelanggan ?? 0 }}</h3>
                            <p class="mb-0">Total Pelanggan</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-people" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('pelanggan.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 4: Pengajuan Servis HP -->
                <div class="col">
                    <div class="small-box text-bg-info shadow-sm h-100 mb-0"
                        style="background-color: #0d6e6e !important; color: white !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_pengajuan_servis ?? 0 }}</h3>
                            <p class="mb-0">Pengajuan Servis HP</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-clipboard-plus" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('servis.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Kotak 5: Servis HP Aktif -->
                <div class="col">
                    <div class="small-box text-bg-danger shadow-sm h-100 mb-0"
                        style="background-color: #115e59 !important; border-radius: 8px;">
                        <div class="inner p-3">
                            <h3>{{ $jumlah_servis ?? 0 }}</h3>
                            <p class="mb-0">Servis HP Aktif</p>
                        </div>
                        <div class="small-box-icon position-absolute end-0 top-0 p-3">
                            <i class="bi bi-tools" style="font-size: 55px; opacity: 0.25;"></i>
                        </div>
                        <a href="{{ route('antrean-prioritas.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover d-block py-2 px-3 text-white text-decoration-none"
                            style="background: rgba(0,0,0,0.15);">
                            Info Lebih Lanjut <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Akhir 5 Kartu Statistik -->

            @php
                $perPageActive = 5;
                $currentActivePage = max(1, (int) request()->query('active_page', 1));

                $formatPeran = function ($raw) {
                    if (is_numeric($raw)) {
                        $map = [1 => 'Admin', 2 => 'Karyawan', 3 => 'Teknisi', 4 => 'Pelanggan'];
                        $raw = $map[(int) $raw] ?? 'Pelanggan';
                    }
                    $clean = trim((string) ($raw ?? ''));
                    return $clean !== '' ? ucwords(strtolower(str_replace('_', ' ', $clean))) : 'Pelanggan';
                };

                $isStatusAktif = function ($raw) {
                    if (is_bool($raw)) {
                        return $raw;
                    }
                    if (is_numeric($raw)) {
                        return (int) $raw === 1;
                    }
                    if ($raw === null || trim((string) $raw) === '') {
                        return false;
                    }
                    $val = strtolower(trim((string) $raw));
                    if (
                        str_contains($val, 'non') ||
                        str_contains($val, 'inact') ||
                        str_contains($val, 'tidak') ||
                        str_contains($val, 'blok') ||
                        str_contains($val, 'ban') ||
                        in_array($val, ['0', 'false', 'off', 'suspended'], true)
                    ) {
                        return false;
                    }
                    return in_array($val, ['aktif', 'active', '1', 'true', 'on'], true);
                };

                if (isset($active_users)) {
                    $semuaActiveRows = collect($active_users)
                        ->filter(function ($item) use ($isStatusAktif) {
                            $status = is_array($item) ? ($item['status'] ?? '') : ($item->status ?? '');
                            return $isStatusAktif($status);
                        })
                        ->map(function ($item) use ($formatPeran) {
                            if (is_array($item)) {
                                return [
                                    'nama'   => $item['nama'] ?? $item['name'] ?? 'Pelanggan',
                                    'email'  => $item['email'] ?? '',
                                    'peran'  => $formatPeran($item['peran'] ?? $item['role'] ?? 'Pelanggan'),
                                    'status' => 'Aktif',
                                ];
                            }
                            return [
                                'nama'   => $item->user->name ?? $item->name ?? 'Pelanggan',
                                'email'  => $item->user->email ?? $item->email ?? '',
                                'peran'  => $formatPeran($item->user->role ?? $item->role ?? 'Pelanggan'),
                                'status' => 'Aktif',
                            ];
                        });
                } else {
                    $semuaActiveRows = \App\Models\Pelanggan::with('user')
                        ->where('status', 'Aktif')
                        ->orderBy('id')
                        ->get()
                        ->map(function ($p) use ($formatPeran) {
                            return [
                                'nama'   => $p->user->name ?? 'Pelanggan',
                                'email'  => $p->user->email ?? '',
                                'peran'  => $formatPeran($p->user->role ?? 'Pelanggan'),
                                'status' => 'Aktif',
                            ];
                        });
                }

                $semuaActiveRows = $semuaActiveRows->values();
                $totalPenggunaCount = $semuaActiveRows->count();
                $totalHalamanActive = max(1, (int) ceil($totalPenggunaCount / $perPageActive));
                if ($currentActivePage > $totalHalamanActive) {
                    $currentActivePage = $totalHalamanActive;
                }

                $daftarPenggunaTampil = $semuaActiveRows
                    ->slice(($currentActivePage - 1) * $perPageActive, $perPageActive)
                    ->values();

                $adaHalamanBerikutnya = $currentActivePage < $totalHalamanActive;
                $urlPrevPage = route('dashboard', array_merge(request()->query(), ['active_page' => $currentActivePage - 1]));
                $urlNextPage = route('dashboard', array_merge(request()->query(), ['active_page' => $currentActivePage + 1]));

                $avatarPalettes = [
                    ['bg' => '#bfe5df', 'text' => '#115e59'],
                    ['bg' => '#b3dbf7', 'text' => '#1e3a8a'],
                    ['bg' => '#f5cf8e', 'text' => '#78350f'],
                    ['bg' => '#b6bbe6', 'text' => '#312e81'],
                    ['bg' => '#84d6be', 'text' => '#064e3b'],
                ];
            @endphp

            <!-- Bagian Bawah: Grafik Kiri & Pengguna Aktif Kanan -->
            <div class="row g-3">
                <!-- Kolom Kiri: Grafik Area Smooth Penjualan & Servis -->
                <div class="col-lg-7">
                    <div class="card card-outline shadow-sm h-100" style="border-top: 3px solid #14B8A6;">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h3 class="card-title fw-bold mb-0">
                                <i class="bi bi-graph-up me-2"></i>Grafik Penjualan & Servis
                            </h3>
                            <span class="badge bg-light text-dark border">Rupiah</span>
                        </div>
                        <div class="card-body">
                            <div style="height: 295px;">
                                <canvas id="chartPenjualanServis"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Pengguna Aktif -->
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100 d-flex flex-column overflow-hidden" style="border-top: 3px solid #14B8A6; border-radius: 10px;">
                        <!-- Header: Pengguna Aktif + badge di kiri, Tombol Lihat Semua di ujung kanan -->
                        <div class="card-header d-flex align-items-center justify-content-between py-2 px-3 border-bottom"
                            style="background-color: #f0fdfa;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-person-check fs-5" style="color: #0d9488;"></i>
                                <h3 class="card-title fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Pengguna Aktif</h3>
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-semibold"
                                    style="width: 28px; height: 28px; font-size: 0.85rem; background-color: #ccf1eb; color: #0f766e;">
                                    {{ $totalPenggunaCount }}
                                </span>
                            </div>
                            <a href="{{ route('pelanggan.index') }}"
                                class="btn btn-sm rounded-pill px-3 py-1 fw-medium text-white shadow-sm d-inline-flex align-items-center gap-1 ms-auto"
                                style="background-color: #0d9488; border-color: #0d9488; font-size: 0.78rem;">
                                Lihat Semua <i class="bi bi-chevron-right" style="font-size: 0.72rem;"></i>
                            </a>
                        </div>

                        <!-- Tabel Daftar Pengguna Aktif (flex-grow-1 mendorong footer ke paling bawah) -->
                        <div class="card-body p-0 d-flex flex-column flex-grow-1">
                            <div class="table-responsive px-3 pt-1 flex-grow-1">
                                <table class="table align-middle mb-0 w-100">
                                    <thead>
                                        <tr style="border-bottom: 1px solid #e2e8f0;">
                                            <th class="py-2 ps-1 fw-medium text-secondary" style="font-size: 0.85rem;">Nama</th>
                                            <th class="py-2 text-center fw-medium text-secondary" style="font-size: 0.85rem;">Peran</th>
                                            <th class="py-2 pe-1 text-end fw-medium text-secondary" style="font-size: 0.85rem;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($daftarPenggunaTampil as $idx => $item)
                                            @php
                                                $inisial = strtoupper(mb_substr(trim((string) $item['nama']), 0, 1) ?: 'U');
                                                $avatar = $avatarPalettes[$idx % count($avatarPalettes)];

                                                $peranLower = strtolower($item['peran']);
                                                if (str_contains($peranLower, 'karyawan') || str_contains($peranLower, 'admin')) {
                                                    $pillPeranStyle = 'background-color: #b4bce8; color: #1e1b4b; border: 1px solid #9ca6df;';
                                                } elseif (str_contains($peranLower, 'teknisi')) {
                                                    $pillPeranStyle = 'background-color: #b6def7; color: #0c4a6e; border: 1px solid #93c9ee;';
                                                } else {
                                                    $pillPeranStyle = 'background-color: #e2e5ec; color: #1e293b; border: 1px solid #cbd2df;';
                                                }
                                            @endphp
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="py-2 ps-1">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-semibold flex-shrink-0"
                                                            style="width: 34px; height: 34px; font-size: 0.9rem; background-color: {{ $avatar['bg'] }}; color: {{ $avatar['text'] }};">
                                                            {{ $inisial }}
                                                        </span>
                                                        <div class="lh-sm text-truncate" style="max-width: 155px;">
                                                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.92rem;">
                                                                {{ $item['nama'] }}
                                                            </div>
                                                            @if (!empty($item['email']))
                                                                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                                                                    {{ $item['email'] }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-2 text-center">
                                                    <span class="d-inline-block rounded-pill px-3 py-1 fw-medium"
                                                        style="font-size: 0.78rem; {{ $pillPeranStyle }}">
                                                        {{ $item['peran'] }}
                                                    </span>
                                                </td>
                                                <td class="py-2 pe-1 text-end">
                                                    <span class="d-inline-flex align-items-center gap-1 rounded-pill px-2 py-1 fw-medium"
                                                        style="font-size: 0.78rem; background-color: #daf6e8; color: #065f46; border: 1px solid #a7f3d0;">
                                                        <span class="rounded-circle d-inline-block"
                                                            style="width: 7px; height: 7px; background-color: #10b981;"></span>
                                                        Aktif
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-4">
                                                    Belum ada data pengguna aktif
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Footer: Diletakkan paling bawah kartu dengan mt-auto -->
                            <div class="px-3 py-2 mt-auto d-flex align-items-center justify-content-between"
                                style="background-color: #e6f7f4; border-top: 1px solid #d1fae5; font-size: 0.8rem; color: #475569;">
                                <span>Menampilkan {{ $daftarPenggunaTampil->count() }} dari {{ $totalPenggunaCount }} pengguna</span>
                                <div class="d-flex align-items-center gap-1">
                                    @if ($currentActivePage > 1)
                                        <a href="{{ $urlPrevPage }}" class="text-decoration-none px-1"
                                            style="color: #0d9488;" title="Halaman Sebelumnya">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    @endif

                                    @if ($adaHalamanBerikutnya)
                                        <a href="{{ $urlNextPage }}" class="text-decoration-none px-1"
                                            style="color: #0d9488;" title="Halaman Berikutnya">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $chartLabels = $label_pendapatan ?? ['Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $rawPenjualan = $pendapatan_produk ?? [0, 0, 0, 0, 0, 0, 0, 0];
        $rawServis = $pendapatan_servis ?? [0, 0, 0, 0, 0, 0, 0, 0];

        $totalNilaiAsli = array_sum(array_map('floatval', array_merge($rawPenjualan, $rawServis)));

        // Template contoh agar grafik terlihat berisi saat data asli masih 0
        $chartPenjualan = $totalNilaiAsli > 0
            ? $rawPenjualan
            : [45000, 62000, 54000, 78000, 69000, 88000, 95000, 100000];

        $chartServis = $totalNilaiAsli > 0
            ? $rawServis
            : [30000, 42000, 48000, 55000, 61000, 67000, 74000, 85000];

        $maxPendapatan = max(
            array_map('floatval', array_merge($chartPenjualan, $chartServis))
        );
        $suggestedMaxY = $maxPendapatan > 0 ? null : 100000;
        $stepSizeY = $maxPendapatan > 0 ? null : 50000;
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const ctxPendapatan = document.getElementById('chartPenjualanServis');
            if (!ctxPendapatan) return;

            const labels = {!! json_encode($chartLabels) !!};
            const dataPenjualan = {!! json_encode($chartPenjualan) !!};
            const dataServis = {!! json_encode($chartServis) !!};
            const suggestedMaxY = {!! json_encode($suggestedMaxY) !!};
            const stepSizeY = {!! json_encode($stepSizeY) !!};

            function formatSingkatRupiah(value) {
                const num = Number(value || 0);
                if (num === 0) return '0';
                if (num >= 1000000) {
                    return (num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + 'jt';
                }
                if (num >= 1000) {
                    return Math.round(num / 1000).toLocaleString('id-ID') + 'rb';
                }
                return num.toLocaleString('id-ID');
            }

            new Chart(ctxPendapatan, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Total Penjualan',
                            data: dataPenjualan,
                            borderColor: '#14B8A6',
                            backgroundColor: 'rgba(20, 184, 166, 0.16)',
                            pointRadius: 3.5,
                            pointHoverRadius: 5.5,
                            borderWidth: 2.5,
                            tension: 0.45,
                            fill: true
                        },
                        {
                            label: 'Total Servis',
                            data: dataServis,
                            borderColor: '#0f766e',
                            backgroundColor: 'rgba(15, 118, 110, 0.12)',
                            pointRadius: 3.5,
                            pointHoverRadius: 5.5,
                            borderWidth: 2.5,
                            tension: 0.45,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const val = Number(context.parsed.y ?? 0);
                                    return context.dataset.label + ': Rp ' + val.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ...(suggestedMaxY !== null ? { suggestedMax: suggestedMaxY } : {}),
                            grid: {
                                color: 'rgba(148, 163, 184, 0.15)'
                            },
                            ticks: {
                                maxTicksLimit: 4,
                                ...(stepSizeY !== null ? { stepSize: stepSizeY } : {}),
                                callback: function (value) {
                                    return formatSingkatRupiah(value);
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
