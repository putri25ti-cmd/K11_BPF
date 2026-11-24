<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk Lengkap - Asia Phone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: '#14B8A6',
                        primaryHover: '#0f9485',
                        accent: '#FFB5A7',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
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
    </style>
</head>
<body class="font-sans text-slate-800 bg-[#F8FAFC] antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- ================= CLEAN STICKY NAVBAR ================= -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
        <!-- DISERAGAMKAN: menggunakan max-w-7xl sama seperti header, main, dan footer -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 whitespace-nowrap">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm flex-shrink-0">
                        <i class="ph-fill ph-device-mobile text-xl"></i>
                    </div>
                    <span class="font-display font-bold text-xl text-slate-800 tracking-tight">Asia<span class="text-primary">Phone</span></span>
                </a>
                
                <!-- Desktop Menu (Katalog Aktif) -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Beranda</a>
                    <a href="{{ route('katalog') }}" class="text-primary font-semibold text-sm whitespace-nowrap">Katalog</a>
                    <a href="{{ route('cek-servis') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Cek Servis</a>
                </div>

                <!-- Action Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="#grid-katalog" class="relative p-2 text-slate-500 hover:text-primary transition-colors" title="Booking Saya">
                        <i class="ph ph-shopping-bag text-xl"></i>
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
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-slate-600 font-medium text-sm">Beranda</a>
            <a href="{{ route('katalog') }}" class="block px-3 py-2 rounded-lg bg-primary/10 text-primary font-semibold text-sm">Katalog</a>
            <a href="{{ route('cek-servis') }}" class="block px-3 py-2 rounded-lg text-slate-600 font-medium text-sm">Cek Servis</a>
            <div class="pt-2">
                <a href="{{ route('login') }}" class="w-full bg-slate-900 text-white py-2.5 rounded-xl font-semibold text-sm flex justify-center items-center gap-2">
                    Login / Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- ================= HEADER & FILTER KATALOG ================= -->
    <section class="bg-white border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary mb-3 transition-colors">
                <i class="ph ph-arrow-left"></i> Kembali ke Beranda
            </a>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Semua Katalog Aksesori & Sparepart</h1>
                    <p class="text-slate-500 mt-1">Menampilkan <span id="jumlah-produk" class="font-semibold text-primary">21</span> produk tersedia di toko kami.</p>
                </div>

                <!-- Search Bar -->
                <div class="relative w-full md:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="ph ph-magnifying-glass text-slate-400 text-lg"></i>
                    </div>
                    <input type="text" id="search-produk" onkeyup="filterProduk()"
                           class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" 
                           placeholder="Cari casing, charger, LCD...">
                </div>
            </div>

            <!-- Filter Kategori -->
            <div class="flex flex-wrap gap-2 mt-6">
                <button onclick="setKategori('Semua', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-semibold bg-primary text-white transition-colors whitespace-nowrap">Semua (21)</button>
                <button onclick="setKategori('Casing & Pelindung', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors whitespace-nowrap">Casing & Pelindung</button>
                <button onclick="setKategori('Charger & Kabel', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors whitespace-nowrap">Charger & Kabel</button>
                <button onclick="setKategori('Sparepart', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors whitespace-nowrap">Sparepart</button>
                <button onclick="setKategori('Audio & Lainnya', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors whitespace-nowrap">Audio & Lainnya</button>
            </div>
        </div>
    </section>

    <!-- ================= GRID 21 CARD PRODUK ================= -->
    <main class="py-12 flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="grid-katalog" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- 21 Card otomatis dirender oleh script di bawah -->
            </div>
        </div>
    </main>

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

    <!-- ================= DATA 21 PRODUK ================= -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        const daftarProduk = [
            { nama: 'Casing iPhone 13 Pro Clear', harga: 'Rp 45.000', stok: 12, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1601593346740-925612772716?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Adaptor Charger 20W Type-C', harga: 'Rp 120.000', stok: 2, kategori: 'Charger & Kabel', img: 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Tempered Glass Samsung S23', harga: 'Rp 35.000', stok: 8, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Kabel Data Type-C Fast Charging', harga: 'Rp 25.000', stok: 24, kategori: 'Charger & Kabel', img: 'https://images.unsplash.com/photo-1584002672322-25f0ad08892f?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Softcase Silicone iPhone 14', harga: 'Rp 50.000', stok: 15, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1603313011101-320f26a4f6f6?auto=format&fit=crop&w=400&q=80' },
            { nama: 'LCD Original iPhone 11', harga: 'Rp 650.000', stok: 3, kategori: 'Sparepart', img: 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Baterai Original Samsung A52', harga: 'Rp 210.000', stok: 6, kategori: 'Sparepart', img: 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Earphone Kabel Type-C Hi-Res', harga: 'Rp 75.000', stok: 10, kategori: 'Audio & Lainnya', img: 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=400&q=80' },
            { nama: 'TWS Bluetooth Wireless Pods', harga: 'Rp 185.000', stok: 5, kategori: 'Audio & Lainnya', img: 'https://images.unsplash.com/photo-1606220588913-b3aacb4d2f46?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Kabel Data Lightning iPhone 1M', harga: 'Rp 40.000', stok: 18, kategori: 'Charger & Kabel', img: 'https://images.unsplash.com/photo-1616410011236-7a42121dd981?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Powerbank 10.000mAh Slim', harga: 'Rp 195.000', stok: 7, kategori: 'Charger & Kabel', img: 'https://images.unsplash.com/photo-1609592424109-dd9892f1b17d?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Tempered Glass Anti-Spy iPhone 13', harga: 'Rp 45.000', stok: 14, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Konektor Cas Xiaomi Redmi Note 11', harga: 'Rp 85.000', stok: 4, kategori: 'Sparepart', img: 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Phone Holder Meja Aluminium', harga: 'Rp 55.000', stok: 9, kategori: 'Audio & Lainnya', img: 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Casing Armor Rugged Redmi Note 12', harga: 'Rp 60.000', stok: 11, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1541877944-ac82a091518a?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Ring Lens Camera Protector iPhone 14 Pro', harga: 'Rp 30.000', stok: 20, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1591337676887-a217a6970a8a?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Car Charger Dual USB Fast Charging 36W', harga: 'Rp 95.000', stok: 6, kategori: 'Charger & Kabel', img: 'https://images.unsplash.com/photo-1595303526913-c7037797ebe7?auto=format&fit=crop&w=400&q=80' },
            { nama: 'LCD Touchscreen Oppo A54 Original', harga: 'Rp 380.000', stok: 2, kategori: 'Sparepart', img: 'https://images.unsplash.com/photo-1512054502232-10a0a035d672?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Fleksibel On/Off Volume Vivo Y20', harga: 'Rp 45.000', stok: 13, kategori: 'Sparepart', img: 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=400&q=80' },
            { nama: 'Mini Bluetooth Speaker Portable Bass', harga: 'Rp 145.000', stok: 4, kategori: 'Audio & Lainnya', img: 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=400&q=80' },
            { nama: 'OTG Adapter Type-C to USB 3.0', harga: 'Rp 20.000', stok: 25, kategori: 'Audio & Lainnya', img: 'https://images.unsplash.com/photo-1618424181497-157f25b6ddd5?auto=format&fit=crop&w=400&q=80' }
        ];

        let kategoriAktif = 'Semua';

        function renderProduk(items) {
            const grid = document.getElementById('grid-katalog');
            document.getElementById('jumlah-produk').textContent = items.length;

            if (items.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center py-12 text-slate-400">Produk tidak ditemukan.</div>`;
                return;
            }

            grid.innerHTML = items.map(p => {
                const badgeColor = p.stok <= 4 ? 'bg-warning' : 'bg-success';
                return `
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col group min-w-0">
                    <div class="relative h-48 bg-slate-100 flex items-center justify-center overflow-hidden">
                        <img src="${p.img}" alt="${p.nama}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-2 left-2 ${badgeColor} text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1">
                            <div class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></div>
                            Stok: ${p.stok}
                        </div>
                        <span class="absolute bottom-2 right-2 bg-slate-900/70 text-white text-[10px] px-2 py-0.5 rounded">
                            ${p.kategori}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="font-semibold text-slate-800 text-lg mb-1 leading-tight line-clamp-1" title="${p.nama}">${p.nama}</h3>
                        <p class="text-primary font-bold text-xl mb-4">${p.harga}</p>
                        
                        <div class="mt-auto">
                            <button class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-lg font-semibold transition-colors flex justify-center items-center gap-2 whitespace-nowrap">
                                <i class="ph-bold ph-shopping-cart"></i> Booking (1x24 Jam)
                            </button>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        function setKategori(kat, btn) {
            kategoriAktif = kat;
            document.querySelectorAll('.btn-kat').forEach(b => {
                b.className = 'btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors whitespace-nowrap';
            });
            btn.className = 'btn-kat px-4 py-1.5 rounded-full text-sm font-semibold bg-primary text-white transition-colors whitespace-nowrap';
            filterProduk();
        }

        function filterProduk() {
            const keyword = document.getElementById('search-produk').value.toLowerCase();
            const hasil = daftarProduk.filter(p => {
                const cocokKat = kategoriAktif === 'Semua' || p.kategori === kategoriAktif;
                const cocokNama = p.nama.toLowerCase().includes(keyword);
                return cocokKat && cocokNama;
            });
            renderProduk(hasil);
        }

        document.addEventListener('DOMContentLoaded', () => renderProduk(daftarProduk));
    </script>
</body>
</html>