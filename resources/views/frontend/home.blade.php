@extends('layouts.frontend.app')

@section('content')
    <!-- ================= MINIMALIST SPLIT HERO SECTION ================= -->
    <section id="servis" class="bg-gradient-to-b from-teal-50/60 to-transparent pt-12 pb-8 lg:pt-16 lg:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

                <!-- Left: Headline & Tracking Card -->
                <div class="lg:col-span-7 flex flex-col justify-center">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 text-xs font-semibold text-primary mb-5 self-start">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                        Layanan Servis & Stok Real-Time
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-800 mb-4 leading-tight">
                        Cek Status Servis & <span class="text-primary">Aksesori Gadget</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-500 mb-10 max-w-xl leading-relaxed">
                        Pantau perbaikan perangkatmu secara langsung menggunakan nomor nota digital, atau booking
                        aksesori pilihan sebelum datang ke toko.
                    </p>

                    <!-- Tracking Card -->
                    <div
                        class="bg-white p-6 sm:p-8 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-slate-100">
                        <div class="mb-4">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Lacak Nota
                                Digital</span>
                        </div>

                        <form action="{{ route('cek-servis') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                            <div class="relative flex-grow">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="ph ph-magnifying-glass text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" id="nota-input" name="nota" required
                                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all"
                                    placeholder="Masukkan No. Nota Servis">
                            </div>
                            <button type="submit"
                                class="bg-primary hover:bg-primaryHover text-white px-8 py-3.5 rounded-xl font-semibold text-sm shadow-md shadow-primary/20 transition-all flex justify-center items-center gap-2 whitespace-nowrap">
                                Lacak Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Clean Gadget Showcase Card -->
                <div class="lg:col-span-5 w-full">
                    <div
                        class="relative w-full h-[300px] sm:h-[400px] lg:h-[440px] rounded-[2rem] overflow-hidden shadow-xl border border-slate-200/50">
                        <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=85"
                            alt="Asia Phone Store & Repair" class="w-full h-full object-cover object-center">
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
                    <div class="rog-track py-1 overflow-hidden whitespace-nowrap flex">
                        <div
                            class="animate-rog-stream font-rog text-3xl sm:text-4xl md:text-[44px] font-black italic tracking-wider uppercase leading-tight">
                            <div class="rog-group flex items-center gap-4 pr-4">
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                            </div>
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
    <section id="katalog" class="pt-12 pb-4 flex-grow">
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

                    <div data-category="{{ strtolower($produk->kategori) }}"
                        class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">

                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            <img src="{{ $fotoSrc }}" alt="{{ $produk->nama_produk }}"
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

                            <p class="text-primary font-bold text-lg mb-4">Rp
                                {{ number_format($produk->harga, 0, ',', '.') }}</p>

                            <div class="mt-auto">
                                <button onclick="bookProduct('{{ addslashes($produk->nama_produk) }}')"
                                    class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                    <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                                </button>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Value Props Cards -->
            <!-- Margin mt-10 dan mb-6 agar tidak terlalu jauh dari produk dan footer -->
            <div class="mt-12 mb-2 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 border-b-4 border-b-blue-500 shadow-md hover:shadow-lg hover:-translate-y-1.5 transition-all duration-300 flex items-start gap-4">
                    <!-- Background dan Ikon diubah menjadi warna biru -->
                    <div
                        class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-shield-check text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Garansi Sparepart 30 Hari</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Jaminan kualitas komponen untuk setiap
                            perbaikan perangkat.</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 border-b-4 border-b-rose-500 shadow-md hover:shadow-lg hover:-translate-y-1.5 transition-all duration-300 flex items-start gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-clock text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Booking Stok 1x24 Jam</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Kunci aksesori incaranmu secara online
                            sebelum datang ke toko.</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 border-b-4 border-b-amber-500 shadow-md hover:shadow-lg hover:-translate-y-1.5 transition-all duration-300 flex items-start gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center flex-shrink-0">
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
        function bookProduct(productName) {
            window.location.href = "/booking?produk=" + encodeURIComponent(productName);
        }
    </script>
@endpush
