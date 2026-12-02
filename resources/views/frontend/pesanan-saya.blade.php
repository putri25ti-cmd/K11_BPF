@extends('layouts.frontend.app')

@section('content')
    <main class="flex-grow py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
                        <i class="ph ph-arrow-left"></i> Kembali ke Beranda
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Pesanan & Booking Saya</h1>
                    <p class="text-slate-500 text-sm mt-1">
                        Tunjukkan <strong>Nomor Pesanan</strong> di kasir toko dalam waktu 1x24 jam untuk pengambilan &
                        pembayaran.
                    </p>
                </div>

                <a href="{{ route('katalog') }}"
                    class="bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition-all inline-flex items-center justify-center gap-2 whitespace-nowrap">
                    <i class="ph-bold ph-plus"></i> Booking Produk
                </a>
            </div>

            <!-- Notifikasi Berhasil Booking -->
            @if (session('success'))
                <div
                    class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl flex items-start gap-3 shadow-sm">
                    <i class="ph-fill ph-check-circle text-emerald-600 text-2xl flex-shrink-0"></i>
                    <p class="text-emerald-800 text-sm leading-relaxed">{!! session('success') !!}</p>
                </div>
            @endif

            <!-- Daftar Kartu Pesanan -->
            <div class="space-y-4">
                @forelse ($pesanans as $item)
                    @php
                        $statusBadge = match ($item->status_pesanan) {
                            'Selesai' => 'bg-emerald-100 text-emerald-700',
                            'Diproses' => 'bg-sky-100 text-sky-700',
                            'Dibatalkan' => 'bg-rose-100 text-rose-700',
                            default => 'bg-amber-100 text-amber-800', // Pending
                        };
                    @endphp

                    <div
                        class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span
                                    class="font-mono font-bold text-sm text-primary bg-teal-50 px-3 py-1 rounded-lg border border-teal-100">
                                    {{ $item->kode_pesanan }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">
                                    {{ $item->status_pesanan }}
                                </span>
                            </div>

                            <h3 class="font-bold text-slate-800 text-base pt-1">
                                {{ $item->produk->nama_produk ?? 'Produk tidak tersedia' }}
                            </h3>
                            <p class="text-xs text-slate-500">
                                Jumlah: <span class="font-semibold text-slate-700">{{ $item->jumlah }} unit</span>
                                &bull; Dipesan pada {{ $item->created_at?->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                            <span class="text-xs text-slate-400 block">Total Bayar di Kasir</span>
                            <span class="text-lg font-bold text-slate-800">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-12 text-center">
                        <div
                            class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <i class="ph ph-shopping-bag text-2xl"></i>
                        </div>
                        <h3 class="font-semibold text-slate-700">Belum Ada Riwayat Booking</h3>
                        <p class="text-sm text-slate-500 mt-1 mb-4">Anda belum pernah melakukan booking produk.</p>
                        <a href="{{ route('katalog') }}"
                            class="inline-flex items-center gap-2 bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                            Lihat Katalog Produk
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </main>
@endsection
