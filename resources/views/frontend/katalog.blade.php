@extends('layouts.frontend.app')

@section('content')
    <!-- ================= HEADER & FILTER KATALOG ================= -->
    <section class="bg-white border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary mb-3 transition-colors">
                <i class="ph ph-arrow-left"></i> Kembali ke Beranda
            </a>

            <form method="GET" action="{{ route('katalog') }}">
                <!-- Menyimpan filter kategori aktif saat menekan tombol Cari -->
                @if (request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Semua Katalog Aksesori & Sparepart</h1>
                        <p class="text-slate-500 mt-1">
                            Menampilkan <span class="font-semibold text-primary">{{ $produks->total() }}</span> produk
                            tersedia di toko kami.
                        </p>
                    </div>

                    <!-- Search Bar + Tombol Clear -->
                    <div class="flex w-full md:w-auto gap-2">
                        <div class="relative flex-grow md:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ph ph-magnifying-glass text-slate-400 text-lg"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                placeholder="Cari casing, charger, LCD...">
                        </div>

                        @if (request('search'))
                            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
                                class="inline-flex items-center px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 bg-slate-50 hover:bg-slate-100 transition-colors">
                                Clear
                            </a>
                        @endif

                        <button type="submit"
                            class="bg-primary hover:bg-primaryHover text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                            Cari
                        </button>
                    </div>
                </div>

                <!-- Filter Kategori -->
                @php
                    $kategoriList = [
                        '' => 'Semua',
                        'Casing & Pelindung' => 'Casing & Pelindung',
                        'Charger & Kabel' => 'Charger & Kabel',
                        'Sparepart' => 'Sparepart',
                        'Audio & Lainnya' => 'Audio & Lainnya',
                    ];
                @endphp

                <div class="flex flex-wrap gap-2 mt-6">
                    @foreach ($kategoriList as $val => $label)
                        <button type="submit" name="kategori" value="{{ $val }}"
                            class="px-4 py-1.5 rounded-full text-sm transition-colors whitespace-nowrap {{ request('kategori') == $val ? 'font-semibold bg-primary text-white' : 'font-medium bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <!-- ================= GRID CARD PRODUK ================= -->
    <div class="py-12 bg-background flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($produks as $produk)
                    @php
                        $fotoSrc =
                            "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect fill='%23f1f5f9' width='400' height='300'/%3E%3Ctext fill='%2394a3b8' font-family='sans-serif' font-size='16' x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle'%3EBelum Ada Foto%3C/text%3E%3C/svg%3E";

                        if (!empty($produk->foto)) {
                            $pathFoto = ltrim($produk->foto, '/');
                            if (str_starts_with($pathFoto, 'http')) {
                                $fotoSrc = $pathFoto;
                            } elseif (str_starts_with($pathFoto, 'assets-admin/')) {
                                $fotoSrc = asset($pathFoto);
                            } else {
                                $pathStorage = str_starts_with($pathFoto, 'produk/')
                                    ? $pathFoto
                                    : 'produk/' . $pathFoto;
                                $fotoSrc = asset('storage/' . $pathStorage);
                            }
                        }
                    @endphp

                    <div
                        class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col group min-w-0">
                        <div class="relative h-48 bg-slate-100 flex items-center justify-center overflow-hidden">
                            <a href="{{ route('katalog.show', $produk->id) }}"
                                class="w-full h-full flex items-center justify-center">
                                <img src="{{ $fotoSrc }}" alt="{{ $produk->nama_produk }}"
                                    class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                            </a>
                            <div
                                class="absolute top-2 left-2 {{ $produk->stok == 0 ? 'bg-rose-500' : ($produk->stok <= 4 ? 'bg-warning' : 'bg-success') }} text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 pointer-events-none">
                                <div
                                    class="w-1.5 h-1.5 bg-white rounded-full {{ $produk->stok > 0 ? 'animate-pulse' : '' }}">
                                </div>
                                Stok: {{ $produk->stok }}
                            </div>
                            @if (!empty($produk->kategori))
                                <span
                                    class="absolute bottom-2 right-2 bg-slate-900/70 text-white text-[10px] px-2 py-0.5 rounded pointer-events-none">
                                    {{ $produk->kategori }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 flex flex-col flex-grow">
                            <a href="{{ route('katalog.show', $produk->id) }}"
                                class="hover:text-primary transition-colors">
                                <h3 class="font-semibold text-slate-800 text-lg mb-1 leading-tight line-clamp-1"
                                    title="{{ $produk->nama_produk }}">
                                    {{ $produk->nama_produk }}
                                </h3>
                            </a>

                            @if (!empty($produk->deskripsi))
                                <p class="text-xs text-slate-500 mb-2 line-clamp-2" title="{{ $produk->deskripsi }}">
                                    {{ $produk->deskripsi }}
                                </p>
                            @endif

                            <p class="text-primary font-bold text-xl mb-4">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>

                            <div class="mt-auto">
                                @if ($produk->stok > 0)
                                    <button type="button" onclick="bookProduct('{{ addslashes($produk->nama_produk) }}')"
                                        class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                        <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                                    </button>
                                @else
                                    <button type="button" disabled
                                        class="w-full bg-slate-200 text-slate-500 py-2.5 rounded-xl font-semibold text-sm cursor-not-allowed flex justify-center items-center gap-2 whitespace-nowrap">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-slate-400">
                        Produk yang Anda cari tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <!-- Tombol Navigasi Pagination -->
            <div class="mt-8">
                {{ $produks->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function bookProduct(productName) {
            window.location.href = "/booking?produk=" + encodeURIComponent(productName);
        }
    </script>
@endpush
