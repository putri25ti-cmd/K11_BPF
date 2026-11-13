<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk Lengkap - Asia Phone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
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
</head>
<body class="font-sans text-slate-800 bg-[#F8FAFC] antialiased flex flex-col min-h-screen">

    <!-- ================= NAVBAR ================= -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2">
                    <i class="ph-fill ph-device-mobile text-primary text-3xl"></i>
                    <span class="font-bold text-xl text-primary tracking-tight">Asia Phone</span>
                </a>
                
                <!-- Desktop Menu (Katalog Aktif) -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="{{ route('home') }}" class="text-slate-500 hover:text-primary transition-colors font-medium">Beranda</a>
                    <a href="{{ route('katalog') }}" class="text-primary font-semibold border-b-2 border-primary py-5">Katalog</a>
                    <a href="{{ route('cek-servis') }}" class="text-slate-500 hover:text-primary transition-colors font-medium">Cek Servis</a>
                </div>

                <div class="hidden md:flex">
                    <a href="#" class="bg-primary hover:bg-primaryHover text-white px-5 py-2 rounded-lg font-semibold shadow-sm transition-all flex items-center gap-2">
                        <i class="ph ph-sign-in text-lg"></i> Login / Daftar
                    </a>
                </div>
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
                    <h1 class="text-3xl font-bold text-slate-800">Semua Katalog Aksesori & Sparepart</h1>
                    <p class="text-slate-500 mt-1">Menampilkan <span id="jumlah-produk" class="font-semibold text-primary">15</span> produk tersedia di toko kami.</p>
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
                <button onclick="setKategori('Semua', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-semibold bg-primary text-white transition-colors">Semua (15)</button>
                <button onclick="setKategori('Casing & Pelindung', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Casing & Pelindung</button>
                <button onclick="setKategori('Charger & Kabel', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Charger & Kabel</button>
                <button onclick="setKategori('Sparepart', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Sparepart</button>
                <button onclick="setKategori('Audio & Lainnya', this)" class="btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Audio & Lainnya</button>
            </div>
        </div>
    </section>

    <!-- ================= GRID 15 CARD PRODUK ================= -->
    <main class="py-12 flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="grid-katalog" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- 15 Card otomatis dirender oleh script di bawah -->
            </div>
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-white border-t border-slate-200 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2 text-slate-500">
                <i class="ph-fill ph-device-mobile text-primary text-2xl"></i>
                <span class="font-semibold">Asia Phone &copy; 2026. BPF Project.</span>
            </div>
            <div class="flex gap-4 text-sm text-slate-500">
                <a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary transition-colors">Kontak Toko</a>
            </div>
        </div>
    </footer>

    <!-- ================= DATA 15 PRODUK ================= -->
    <script>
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
            { nama: 'Casing Armor Rugged Redmi Note 12', harga: 'Rp 60.000', stok: 11, kategori: 'Casing & Pelindung', img: 'https://images.unsplash.com/photo-1541877944-ac82a091518a?auto=format&fit=crop&w=400&q=80' }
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
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col group">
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
                        <h3 class="font-semibold text-slate-800 text-lg mb-1 leading-tight">${p.nama}</h3>
                        <p class="text-primary font-bold text-xl mb-4">${p.harga}</p>
                        
                        <div class="mt-auto">
                            <button class="w-full bg-primary hover:bg-primaryHover text-white py-2.5 rounded-lg font-semibold transition-colors flex justify-center items-center gap-2">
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
                b.className = 'btn-kat px-4 py-1.5 rounded-full text-sm font-medium bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors';
            });
            btn.className = 'btn-kat px-4 py-1.5 rounded-full text-sm font-semibold bg-primary text-white transition-colors';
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