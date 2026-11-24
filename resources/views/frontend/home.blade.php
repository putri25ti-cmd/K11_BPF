<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asia Phone - Toko & Servis HP</title>
    
    <!-- Google Fonts: Inter, Plus Jakarta Sans & Orbitron (Gaya ROG Gaming) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Orbitron:wght@700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        rog: ['Orbitron', 'sans-serif'],
                    },
                    colors: {
                        primary: '#14B8A6',    /* Turquoise */
                        primaryHover: '#0f9485',
                        accent: '#FFB5A7',     /* Peach-Pink */
                        success: '#10B981',    /* Green */
                        warning: '#F59E0B',    /* Yellow */
                        danger: '#EF4444',     /* Red */
                        background: '#F8FAFC', /* Soft Gray/Blue bg */
                    }
                }
            }
        }
    </script>
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body {
            background-color: #F8FAFC;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Menjaga proporsi isi website tetap konsisten dan TIDAK mengecil di layar besar */
        @media (min-width: 1440px) {
            html {
                font-size: 17px;
            }
        }
        @media (min-width: 1920px) {
            html {
                font-size: 18.5px;
            }
        }

        /* Animasi Dual ASIA PHONE Super Smooth (Hardware Accelerated) */
        @keyframes rogUltraSmooth {
            0% {
                transform: translate3d(-50%, 0, 0);
            }
            100% {
                transform: translate3d(0%, 0, 0);
            }
        }

        @keyframes rogSoftGlow {
            0%, 100% {
                text-shadow: 0 0 12px rgba(255, 255, 255, 0.35), 2px 2px 0px #0f766e;
            }
            50% {
                text-shadow: 0 0 22px rgba(255, 255, 255, 0.85), 0 0 32px #5eead4, 2px 2px 0px #0f766e;
            }
        }

        .rog-track {
            width: 100%;
            overflow: hidden;
            display: flex;
            /* Efek fade lembut di ujung kiri dan kanan agar masuk/keluarnya super halus */
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
        }

        .animate-rog-stream {
            display: flex;
            width: max-content;
            will-change: transform;
            animation: rogUltraSmooth 14s linear infinite, rogSoftGlow 3.5s ease-in-out infinite;
        }

        .rog-group {
            display: flex;
            align-items: center;
            gap: 4.5rem;
            padding-right: 4.5rem;
            white-space: nowrap;
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- ================= CLEAN STICKY NAVBAR ================= -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 whitespace-nowrap">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm flex-shrink-0">
                        <i class="ph-fill ph-device-mobile text-xl"></i>
                    </div>
                    <span class="font-display font-bold text-xl text-slate-800 tracking-tight">Asia<span class="text-primary">Phone</span></span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-primary font-semibold text-sm whitespace-nowrap">Beranda</a>
                    <a href="{{ route('katalog') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Katalog</a>
                    <a href="{{ route('cek-servis') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Cek Servis</a>
                </div>

                <!-- Action Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="#katalog" class="relative p-2 text-slate-500 hover:text-primary transition-colors" title="Booking Saya">
                        <i class="ph ph-shopping-bag text-xl"></i>
                        <span id="cart-dot" class="hidden absolute top-1.5 right-1.5 w-2 h-2 bg-primary rounded-full"></span>
                    </a>
                    <a href="{{ route('login') }}" class="bg-slate-900 hover:bg-primary text-white px-4 py-2 rounded-xl font-semibold text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
                        <i class="ph ph-sign-in text-base"></i>
                        Login / Daftar
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i class="ph ph-list text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 px-4 pt-2 pb-4 space-y-1.5">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg bg-primary/10 text-primary font-semibold text-sm">Beranda</a>
            <a href="{{ route('katalog') }}" class="block px-3 py-2 rounded-lg text-slate-600 font-medium text-sm">Katalog</a>
            <a href="{{ route('cek-servis') }}" class="block px-3 py-2 rounded-lg text-slate-600 font-medium text-sm">Cek Servis</a>
            <div class="pt-2">
                <a href="{{ route('login') }}" class="w-full bg-slate-900 text-white py-2.5 rounded-xl font-semibold text-sm flex justify-center items-center gap-2">
                    Login / Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- ================= MINIMALIST SPLIT HERO SECTION ================= -->
    <section id="servis" class="bg-gradient-to-b from-white to-background pt-12 pb-8 lg:pt-14 lg:pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- Left: Headline & Tracking Card (7 Cols) -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 text-xs font-semibold text-primary mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                        Layanan Servis & Stok Real-Time
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-800 mb-4 leading-tight">
                        Cek Status Servis & <span class="text-primary">Aksesori Gadget</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-500 mb-8 max-w-xl leading-relaxed">
                        Pantau perbaikan perangkatmu secara langsung menggunakan nomor nota digital, atau booking aksesori pilihan sebelum datang ke toko.
                    </p>

                    <!-- Tracking Card -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/90">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-semibold text-slate-400">Lacak Nota Digital</span>
                            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                <span>Contoh:</span>
                                <button type="button" onclick="fillNota('SRV-003')" class="text-primary hover:underline font-mono font-medium">SRV-003</button>
                            </div>
                        </div>

                        <form action="{{ route('cek-servis') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                            <div class="relative flex-grow">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="ph ph-magnifying-glass text-slate-400 text-lg"></i>
                                </div>
                                <input type="text" 
                                       id="nota-input"
                                       name="nota"
                                       required
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all" 
                                       placeholder="Masukkan No. Nota (Contoh: SRV-003)">
                            </div>
                            <button type="submit" class="bg-primary hover:bg-primaryHover text-white px-6 py-3 rounded-xl font-semibold text-sm shadow-sm transition-all flex justify-center items-center gap-2 whitespace-nowrap">
                                Lacak Status
                            </button>
                        </form>

                        <!-- Subtle Inline Queue Alert -->
                        <div class="mt-4 bg-amber-50/80 border border-amber-200/80 px-4 py-3 rounded-xl flex items-start sm:items-center gap-3">
                            <i class="ph-fill ph-warning-circle text-warning text-xl flex-shrink-0 mt-0.5 sm:mt-0"></i>
                            <p class="text-amber-800 text-xs sm:text-sm leading-relaxed">
                                <span class="font-semibold text-amber-900">Info Antrean:</span> Terdapat penanganan darurat (<span class="font-bold">Tiket #003</span>), estimasi antrean Anda mundur 1 nomor.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right: Clean Gadget Showcase Card (5 Cols) -->
                <div class="lg:col-span-5">
                    <div class="relative max-w-md lg:max-w-none mx-auto">
                        <div class="rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-lg aspect-[4/3]">
                            <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=85" 
                                 alt="Asia Phone Store & Repair" 
                                 class="w-full h-full object-cover">
                        </div>

                        <!-- Single Subtle Floating Status Pill -->
                        <div class="hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-md border border-slate-100 absolute -bottom-4 left-6 right-6">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-success flex items-center justify-center flex-shrink-0">
                                <i class="ph-fill ph-shield-check text-xl"></i>
                            </div>
                            <div class="flex-grow">
                                <p class="text-xs font-bold text-slate-800">Teknisi Tersertifikasi & Bergaransi</p>
                                <p class="text-[11px] text-slate-500">Estimasi transparan • Cek kerusakan gratis</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= BANNER ASIA PHONE (ULTRA SMOOTH TANPA PETIR) ================= -->
    <section class="pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0d9488] via-primary to-[#0f766e] p-6 sm:p-8 text-white shadow-md">
                
                <!-- Aksen Geometris Gaming Halus di Latar Belakang -->
                <div class="absolute -right-8 -top-10 w-60 h-60 bg-white/10 rotate-45 pointer-events-none"></div>
                <div class="absolute left-1/3 -bottom-16 w-44 h-44 bg-teal-950/15 rotate-12 pointer-events-none"></div>

                <!-- Kontainer Penuh Kiri ke Kanan -->
                <div class="relative z-10 w-full">
                    <!-- Lintasan Dual Running Text ASIA PHONE Super Smooth -->
                    <div class="rog-track py-1">
                        <div class="animate-rog-stream font-rog text-3xl sm:text-4xl md:text-[44px] font-black italic tracking-wider uppercase leading-tight">
                            <!-- Grup 1 -->
                            <div class="rog-group">
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                            </div>
                            <!-- Grup 2 (Identik persis untuk looping mulus 0% -> -50%) -->
                            <div class="rog-group" aria-hidden="true">
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                                <span>ASIA PHONE</span>
                                <span class="w-2.5 h-2.5 bg-teal-200/80 rotate-45 inline-block"></span>
                            </div>
                        </div>
                    </div>

                    <p class="text-teal-50 text-xs sm:text-sm mt-1.5 text-center sm:text-left">
                        Pusat aksesori gadget & layanan servis bergaransi — booking online sekarang untuk kunci stok selama 1x24 jam.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= CATALOG SECTION ================= -->
    <section id="katalog" class="py-12 flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-6">
                <div>
                    <h2 class="font-display text-2xl font-bold text-slate-800">Katalog Aksesori & Sparepart</h2>
                    <p class="text-slate-500 text-sm mt-1">Stok real-time tersinkronisasi dengan gudang fisik kami.</p>
                </div>
                <a href="{{ route('katalog') }}" class="hidden sm:inline-flex text-primary font-semibold text-sm hover:text-primaryHover items-center gap-1 whitespace-nowrap">
                    Lihat Semua <i class="ph ph-arrow-right"></i>
                </a>
            </div>

            <!-- Minimal Category Filter -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-6">
                <button onclick="filterProducts('all', this)" class="filter-btn bg-slate-800 text-white px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors">
                    Semua
                </button>
                <button onclick="filterProducts('casing', this)" class="filter-btn bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors">
                    Casing
                </button>
                <button onclick="filterProducts('charger', this)" class="filter-btn bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors">
                    Charger
                </button>
                <button onclick="filterProducts('screen', this)" class="filter-btn bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors">
                    Tempered Glass
                </button>
                <button onclick="filterProducts('cable', this)" class="filter-btn bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors">
                    Kabel Data
                </button>
            </div>

            <!-- Product Grid (4 Card Pilihan) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1 -->
                <div data-category="casing" class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1601593346740-925612772716?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Casing iPhone 13 Pro" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 bg-success rounded-full"></span>
                            Stok: 12
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <span class="text-xs text-slate-400 mb-0.5">Casing</span>
                        <h3 class="font-semibold text-slate-800 text-base mb-2 leading-snug line-clamp-1">Casing iPhone 13 Pro Clear</h3>
                        <p class="text-primary font-bold text-lg mb-4">Rp 45.000</p>
                        
                        <div class="mt-auto">
                            <button onclick="bookProduct('Casing iPhone 13 Pro Clear')" class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div data-category="charger" class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1583863788434-e58a36330cf0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Charger 20W Type-C" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                            Stok: 2
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <span class="text-xs text-slate-400 mb-0.5">Charger</span>
                        <h3 class="font-semibold text-slate-800 text-base mb-2 leading-snug line-clamp-1">Adaptor Charger 20W Type-C</h3>
                        <p class="text-primary font-bold text-lg mb-4">Rp 120.000</p>
                        
                        <div class="mt-auto">
                            <button onclick="bookProduct('Adaptor Charger 20W Type-C')" class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div data-category="screen" class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Tempered Glass S23" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 bg-success rounded-full"></span>
                            Stok: 8
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <span class="text-xs text-slate-400 mb-0.5">Tempered Glass</span>
                        <h3 class="font-semibold text-slate-800 text-base mb-2 leading-snug line-clamp-1">Tempered Glass Samsung S23</h3>
                        <p class="text-primary font-bold text-lg mb-4">Rp 35.000</p>
                        
                        <div class="mt-auto">
                            <button onclick="bookProduct('Tempered Glass Samsung S23')" class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div data-category="cable" class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group min-w-0">
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1584002672322-25f0ad08892f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Kabel Data Type-C" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 bg-success rounded-full"></span>
                            Stok: 24
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <span class="text-xs text-slate-400 mb-0.5">Kabel Data</span>
                        <h3 class="font-semibold text-slate-800 text-base mb-2 leading-snug line-clamp-1">Kabel Data Type-C Fast Charging</h3>
                        <p class="text-primary font-bold text-lg mb-4">Rp 25.000</p>
                        
                        <div class="mt-auto">
                            <button onclick="bookProduct('Kabel Data Type-C Fast Charging')" class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                            </button>
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- Mobile View All Button -->
            <div class="mt-6 sm:hidden">
                <a href="{{ route('katalog') }}" class="w-full border border-primary text-primary hover:bg-primary hover:text-white py-2.5 rounded-xl font-semibold text-sm transition-colors flex justify-center items-center gap-2">
                    Lihat Semua Produk
                </a>
            </div>

            <!-- Value Props Cards -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-teal-50 text-primary flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-shield-check text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Garansi Sparepart 30 Hari</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Jaminan kualitas komponen untuk setiap perbaikan perangkat.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-clock text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Booking Stok 1x24 Jam</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Kunci aksesori incaranmu secara online sebelum datang ke toko.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-success flex items-center justify-center flex-shrink-0">
                        <i class="ph-fill ph-broadcast text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">Pantau Servis Real-Time</h4>
                        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">Cek status pengerjaan kapan saja lewat nomor nota digital.</p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <!-- ================= FOOTER MINIMALIS & RINGKAS ================= -->
    <footer class="bg-gradient-to-r from-slate-900 via-slate-800 to-teal-950 text-slate-300 border-t-4 border-primary mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            
            <!-- Grid 3 Kolom Padat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-5 border-b border-slate-700/70 text-xs">
                
                <!-- Kolom 1: Brand & Alamat Singkat -->
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <i class="ph-fill ph-device-mobile text-primary text-xl"></i>
                        <span class="font-bold text-base text-white tracking-tight">Asia Phone</span>
                    </div>
                    <p class="text-slate-400 leading-relaxed mb-2.5">
                        Pusat aksesori, sparepart original & servis HP bergaransi real-time.
                    </p>
                    <p class="text-slate-400 flex items-center gap-1.5">
                        <i class="ph-fill ph-map-pin text-primary text-sm"></i> Jl. Utama Asia Phone No. 12 &bull; <span class="text-slate-300">+62 812-3456-7890</span>
                    </p>
                </div>

                <!-- Kolom 2: Tabel Jam Operasional Mini -->
                <div>
                    <h4 class="text-white font-semibold uppercase tracking-wider mb-2 border-l-2 border-accent pl-2">
                        Jam Operasional
                    </h4>
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-slate-800">
                            <tr>
                                <td class="py-1 text-slate-400">Senin - Jumat</td>
                                <td class="py-1 text-right font-medium text-white">09.00 - 21.00</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-slate-400">Sabtu</td>
                                <td class="py-1 text-right font-medium text-white">09.00 - 22.00</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-slate-400">Minggu</td>
                                <td class="py-1 text-right font-medium text-accent">10.00 - 18.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Kolom 3: Navigasi & Sosial Media -->
                <div class="md:text-right flex flex-col justify-between">
                    <div>
                        <h4 class="text-white font-semibold uppercase tracking-wider mb-2 md:border-r-2 md:border-primary md:pr-2 border-l-2 md:border-l-0 border-primary pl-2 md:pl-0">
                            Menu Cepat
                        </h4>
                        <div class="flex flex-wrap md:justify-end gap-4 text-slate-400 font-medium">
                            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                            <a href="{{ route('katalog') }}" class="hover:text-primary transition-colors">Katalog</a>
                            <a href="{{ route('cek-servis') }}" class="hover:text-primary transition-colors">Cek Servis</a>
                        </div>
                    </div>

                    <div class="flex md:justify-end items-center gap-2 mt-3">
                        <a href="#" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-primary text-white transition-colors inline-flex items-center gap-1 border border-slate-700">
                            <i class="ph-fill ph-whatsapp-logo text-sm"></i> WhatsApp
                        </a>
                        <a href="#" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-primary text-white transition-colors inline-flex items-center gap-1 border border-slate-700">
                            <i class="ph-fill ph-instagram-logo text-sm"></i> Instagram
                        </a>
                    </div>
                </div>

            </div>

            <!-- Baris Copyright Tipis -->
            <div class="pt-4 flex flex-col sm:flex-row justify-between items-center gap-2 text-[11px] text-slate-400">
                <p>&copy; 2026 <span class="text-white font-semibold">Asia Phone</span>. BPF Project.</p>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-primary transition-colors">Privasi</a>
                </div>
            </div>

        </div>
    </footer>

    <!-- ================= SUBTLE TOAST NOTIFICATION ================= -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 max-w-xs">
            <i class="ph-fill ph-check-circle text-success text-xl flex-shrink-0"></i>
            <div>
                <p class="text-xs font-semibold" id="toast-title">Berhasil Dibooking</p>
                <p class="text-[11px] text-slate-300" id="toast-desc">Stok dikunci 1x24 jam.</p>
            </div>
        </div>
    </div>

    <!-- ================= JAVASCRIPT ================= -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Quick Fill Nota
        function fillNota(code) {
            const input = document.getElementById('nota-input');
            input.value = code;
            input.focus();
        }

        // Category Filter
        function filterProducts(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-slate-800', 'text-white', 'font-semibold');
                b.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200', 'font-medium');
            });
            btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200', 'font-medium');
            btn.classList.add('bg-slate-800', 'text-white', 'font-semibold');

            document.querySelectorAll('.product-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // Booking Feedback
        let toastTimeout;
        function bookProduct(productName) {
            const dot = document.getElementById('cart-dot');
            if (dot) dot.classList.remove('hidden');

            const toast = document.getElementById('toast');
            document.getElementById('toast-title').textContent = 'Stok Dikunci (1x24 Jam)';
            document.getElementById('toast-desc').textContent = productName;
            
            toast.classList.remove('translate-y-20', 'opacity-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }
    </script>

</body>
</html>