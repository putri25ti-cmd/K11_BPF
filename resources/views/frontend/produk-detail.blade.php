@extends('layouts.frontend.app')

@section('content')
    @php
        // Menampilkan tulisan "Belum Ada Foto" jika produk tidak memiliki foto
        $fallbackImg =
            "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='450' viewBox='0 0 600 450'%3E%3Crect fill='%23f1f5f9' width='600' height='450'/%3E%3Ctext fill='%2394a3b8' font-family='sans-serif' font-size='20' x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle'%3EBelum Ada Foto%3C/text%3E%3C/svg%3E";

        $fotoUtama = $fallbackImg;
        if (!empty($produk->foto)) {
            $pathFoto = ltrim($produk->foto, '/');
            if (str_starts_with($pathFoto, 'http')) {
                $fotoUtama = $pathFoto;
            } elseif (str_starts_with($pathFoto, 'assets-admin/')) {
                $fotoUtama = asset($pathFoto);
            } else {
                $pathStorage = str_starts_with($pathFoto, 'produk/')
                    ? $pathFoto
                    : 'produk/' . $pathFoto;
                $fotoUtama = asset('storage/' . $pathStorage);
            }
        }

        $deskripsiProduk =
            $produk->deskripsi ??
            ($produk->deskripsi_produk ?? ($produk->keterangan ?? ($produk->spesifikasi ?? null)));
    @endphp

    <!-- ================= BREADCRUMB ================= -->
    <section class="bg-white border-b border-slate-200 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
            <nav class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('katalog') }}" class="hover:text-primary transition-colors">Katalog</a>
                @if (!empty($produk->kategori))
                    <i class="ph ph-caret-right text-xs"></i>
                    <a href="{{ route('katalog', ['kategori' => $produk->kategori]) }}"
                        class="hover:text-primary transition-colors">
                        {{ $produk->kategori }}
                    </a>
                @endif
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-slate-800 font-medium line-clamp-1 max-w-[200px] sm:max-w-xs">
                    {{ $produk->nama_produk }}
                </span>
            </nav>

            <a href="{{ route('katalog') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-primary transition-colors">
                <i class="ph ph-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </section>

    <!-- ================= KONTEN DETAIL PRODUK ================= -->
    <section class="py-10 bg-background flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                    <!-- Kolom Kiri: Gambar Produk -->
                    <div class="lg:col-span-5">
                        <div
                            class="relative aspect-[4/3] bg-slate-100 rounded-2xl border border-slate-200 overflow-hidden flex items-center justify-center">
                            <img src="{{ $fotoUtama }}" alt="{{ $produk->nama_produk }}"
                                class="w-full h-full object-cover">
                            @if (!empty($produk->kategori))
                                <span
                                    class="absolute bottom-3 right-3 bg-slate-900/75 text-white text-xs font-medium px-3 py-1 rounded-full">
                                    {{ $produk->kategori }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Kolom Kanan: Info, Harga, Stok, Booking & Deskripsi -->
                    <div class="lg:col-span-7 flex flex-col">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            @if (!empty($produk->kategori))
                                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                                    {{ $produk->kategori }}
                                </span>
                            @endif

                            @if (($produk->stok ?? 0) > 4)
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Stok: {{ $produk->stok }}
                                </span>
                            @elseif (($produk->stok ?? 0) > 0)
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    Stok Terbatas: {{ $produk->stok }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-rose-100 text-rose-700">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    Stok Habis
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 mb-3">
                            {{ $produk->nama_produk }}
                        </h1>

                        <p class="text-3xl font-extrabold text-primary pb-5 mb-6 border-b border-slate-200">
                            Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3 mb-7">
                            <input type="number" id="jumlahBooking" value="1" min="1"
                                max="{{ max(1, (int) ($produk->stok ?? 1)) }}"
                                class="w-20 px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800">

                            @if (($produk->stok ?? 0) > 0)
                                <button type="button"
                                    onclick="bookingProdukDetail('{{ addslashes($produk->nama_produk) }}')"
                                    class="bg-primary hover:bg-primaryHover text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors inline-flex items-center gap-2">
                                    <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                                </button>
                            @else
                                <button type="button" disabled
                                    class="bg-slate-200 text-slate-500 px-6 py-2.5 rounded-xl font-semibold text-sm cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>

                        <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-5">
                            <h2 class="text-base font-bold text-slate-800 mb-2">Deskripsi Produk</h2>
                            @if (!empty(trim((string) $deskripsiProduk)))
                                <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                                    {{ $deskripsiProduk }}
                                </p>
                            @else
                                <p class="text-slate-400 italic text-sm">
                                    Belum ada deskripsi detail untuk produk ini.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produk Terkait -->
            @if (!empty($produkTerkait) && count($produkTerkait) > 0)
                <div class="mt-12">
                    <h2 class="text-xl font-bold text-slate-800 mb-5">Produk Terkait</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                        @foreach ($produkTerkait as $item)
                            @php
                                $itemFoto = $fallbackImg;
                                if (!empty($item->foto)) {
                                    $pathItem = ltrim($item->foto, '/');
                                    if (str_starts_with($pathItem, 'http')) {
                                        $itemFoto = $pathItem;
                                    } elseif (str_starts_with($pathItem, 'assets-admin/')) {
                                        $itemFoto = asset($pathItem);
                                    } else {
                                        $pathStorageItem = str_starts_with($pathItem, 'produk/')
                                            ? $pathItem
                                            : 'produk/' . $pathItem;
                                        // Jika menggunakan foto upload dari komputer
                                        $itemFoto = asset('storage/' . $pathStorageItem);
                                    }
                                }
                            @endphp
                            <a href="{{ route('katalog.show', $item->id) }}"
                                class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col group">
                                <div class="h-44 bg-slate-100 overflow-hidden">
                                    <img src="{{ $itemFoto }}" alt="{{ $item->nama_produk }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-4 flex flex-col flex-grow">
                                    <h3 class="font-semibold text-slate-800 text-sm mb-1 line-clamp-1">
                                        {{ $item->nama_produk }}
                                    </h3>
                                    <p class="text-primary font-bold text-base mt-auto">
                                        Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function bookingProdukDetail(namaProduk) {
            const input = document.getElementById('jumlahBooking');
            const qty = input ? Math.max(1, parseInt(input.value || 1, 10)) : 1;
            window.location.href = "/booking?produk=" + encodeURIComponent(namaProduk) + "&qty=" + qty;
        }
    </script>
@endpush
