@extends('layouts.frontend.app')

@section('content')
    <!-- ================= MINIMALIST SPLIT HERO SECTION ================= -->
    <section id="servis" class="bg-gradient-to-b from-white to-background pt-12 pb-8 lg:pt-14 lg:pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left: Headline & Tracking Card -->
                <div class="lg:col-span-7">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 text-xs font-semibold text-primary mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                        Layanan Servis & Stok Real-Time
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-800 mb-4 leading-tight">
                        Cek Status Servis & <span class="text-primary">Aksesori Gadget</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-500 mb-8 max-w-xl leading-relaxed">
                        Pantau perbaikan perangkatmu secara langsung menggunakan nomor nota digital, atau booking
                        aksesori pilihan sebelum datang ke toko.
                    </p>

                    <!-- Tracking Card -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/90">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-semibold text-slate-400">Lacak Nota Digital</span>
                            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                <span>Contoh:</span>
                                <button type="button" onclick="fillNota('SRV-003')"
                                    class="text-primary hover:underline font-mono font-medium">SRV-003</button>
                            </div>
                        </div>

                        <form action="{{ route('cek-servis') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                            <div class="relative flex-grow">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="ph ph-magnifying-glass text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" id="nota-input" name="nota" required
                                    class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all"
                                    placeholder="Masukkan No. Nota (Contoh: SRV-003)">
                            </div>
                            <button type="submit"
                                class="bg-primary hover:bg-primaryHover text-white px-6 py-3 rounded-xl font-semibold text-sm shadow-sm transition-all flex justify-center items-center gap-2 whitespace-nowrap">
                                Lacak Status
                            </button>
                        </form>

                        <!-- Subtle Inline Queue Alert -->
                        <div
                            class="mt-4 bg-amber-50/80 border border-amber-200/80 px-4 py-3 rounded-xl flex items-start sm:items-center gap-3">
                            <i class="ph-fill ph-warning-circle text-warning text-xl flex-shrink-0 mt-0.5 sm:mt-0"></i>
                            <p class="text-amber-800 text-xs sm:text-sm leading-relaxed">
                                <span class="font-semibold text-amber-900">Info Antrean:</span> Terdapat penanganan
                                darurat (<span class="font-bold">Tiket #003</span>), estimasi antrean Anda mundur 1 nomor.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right: Clean Gadget Showcase Card -->
                <div class="lg:col-span-5">
                    <div class="relative max-w-md lg:max-w-none mx-auto">
                        <div
                            class="rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-lg aspect-[4/3]">
                            <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=85"
                                alt="Asia Phone Store & Repair" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= BANNER ASIA PHONE ================= -->
    <section class="pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0d9488] via-primary to-[#0f766e] p-6 sm:p-8 text-white shadow-md">

                <div class="absolute -right-8 -top-10 w-60 h-60 bg-white/10 rotate-45 pointer-events-none"></div>
                <div class="absolute left-1/3 -bottom-16 w-44 h-44 bg-teal-950/15 rotate-12 pointer-events-none"></div>

                <div class="relative z-10 w-full">
                    <!-- Wrapper utama dengan overflow hidden -->
                    <div class="rog-track py-1 overflow-hidden whitespace-nowrap flex">
                        <!-- Container animasi -->
                        <div
                            class="animate-rog-stream font-rog text-3xl sm:text-4xl md:text-[44px] font-black italic tracking-wider uppercase leading-tight">

                            <!-- Group 1 -->
                            <div class="rog-group flex items-center gap-4 pr-4">
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                            </div>

                            <!-- Group 2 (Duplikat persis dari Group 1 untuk loop tanpa batas) -->
                            <div class="rog-group flex items-center gap-4 pr-4" aria-hidden="true">
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                            </div>

                        </div>
                    </div>

                    <p class="text-teal-50 text-xs sm:text-sm mt-3 text-center sm:text-left relative z-20">
                        Pusat aksesori gadget & layanan servis bergaransi — booking online sekarang untuk kunci stok selama
                        1x24 jam.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= CATALOG SECTION ================= -->
    <section id="katalog" class="py-12 flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-6">
                <div>
                    <h2 class="font-display text-2xl font-bold text-slate-800">Katalog Aksesori & Sparepart</h2>
                    <p class="text-slate-500 text-sm mt-1">Stok real-time tersinkronisasi dengan gudang fisik kami.</p>
                </div>
                <a href="{{ route('katalog') }}"
                    class="hidden sm:inline-flex text-primary font-semibold text-sm hover:text-primaryHover items-center gap-1 whitespace-nowrap">
                    Lihat Semua <i class="ph ph-arrow-right"></i>
                </a>
            </div>


            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach ($produks as $produk)
                    <div data-category="{{ strtolower($produk->kategori) }}"
                        class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">

                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            <!-- Menampilkan foto produk (Gunakan placeholder jika foto kosong) -->
                            @php
                                $fotoUrl =
                                    "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect fill='%23f1f5f9' width='400' height='300'/%3E%3Ctext fill='%2394a3b8' font-family='sans-serif' font-size='16' x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle'%3EBelum Ada Foto%3C/text%3E%3C/svg%3E";
                                if ($produk->foto) {
                                    $fotoUrl = str_starts_with($produk->foto, 'http')
                                        ? $produk->foto
                                        : asset('storage/produk/' . $produk->foto);
                                }
                            @endphp

                            <img src="{{ $fotoUrl }}" alt="{{ $produk->nama_produk }}"
                                class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">

                            <div
                                class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 bg-success rounded-full"></span> Stok: {{ $produk->stok }}
                            </div>
                        </div>

                        <div class="p-4 flex flex-col flex-grow">
                            <span class="text-xs text-slate-400 mb-0.5">{{ $produk->kategori }}</span>
                            <h3 class="font-semibold text-slate-800 text-base mb-2 leading-snug line-clamp-1">
                                {{ $produk->nama_produk }}</h3>

                            <!-- Format harga menjadi Rupiah -->
                            <p class="text-primary font-bold text-lg mb-4">Rp
                                {{ number_format($produk->harga, 0, ',', '.') }}</p>

                            <div class="mt-auto">
                                <button onclick="bookProduct('{{ $produk->nama_produk }}')"
                                    class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                    <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                                </button>
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

            <!-- Value Props Cards -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div
                        class="w-11 h-11 rounded-xl bg-teal-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-shield-check text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Garansi Sparepart 30 Hari</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Jaminan kualitas komponen untuk setiap
                            perbaikan perangkat.</p>
                    </div>
                </div>
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div
                        class="w-11 h-11 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-clock text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Booking Stok 1x24 Jam</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Kunci aksesori incaranmu secara online
                            sebelum datang ke toko.</p>
                    </div>
                </div>
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div
                        class="w-11 h-11 rounded-xl bg-emerald-50 text-success flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-broadcast text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Pantau Servis Real-Time</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Cek status pengerjaan kapan saja lewat
                            nomor nota digital.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // 1. Fungsi Redirect Tombol Booking
        function bookProduct(productName) {
            window.location.href = "/booking?produk=" + encodeURIComponent(productName);
        }

        function fillNota(kode) {
            const input = document.getElementById('nota-input');
            if (input) {
                input.value = kode;
                input.focus();
            }
        }
    </script>
@endpush
