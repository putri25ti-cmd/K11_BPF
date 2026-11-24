<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Booking - Asia Phone</title>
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
                        warning: '#F59E0B',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="font-sans bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar Singkat -->
    <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-3xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white">
                    <i class="ph-fill ph-device-mobile text-lg"></i>
                </div>
                <span class="font-display font-bold text-lg text-slate-800">Asia<span class="text-primary">Phone</span></span>
            </a>
            <a href="{{ route('katalog') }}" class="text-xs font-semibold text-slate-500 hover:text-primary flex items-center gap-1">
                <i class="ph ph-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </nav>

    <main class="max-w-3xl w-full mx-auto px-4 py-8 flex-grow">
        <div class="mb-6">
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-800">Form Booking Online</h1>
            <p class="text-sm text-slate-500 mt-1">Isi data di bawah ini untuk mengunci stok aksesori atau mendaftarkan antrean servis HP.</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            
            <!-- Pilih Jenis Booking -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button type="button" id="btn-type-produk" onclick="setBookingType('produk')" class="p-3.5 rounded-2xl border-2 border-primary bg-teal-50/60 text-left transition-all">
                    <div class="flex items-center gap-2 text-primary font-bold text-sm">
                        <i class="ph-fill ph-shopping-bag text-lg"></i> Booking Produk
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Kunci stok barang 1x24 jam sebelum ambil ke toko.</p>
                </button>

                <button type="button" id="btn-type-servis" onclick="setBookingType('servis')" class="p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 text-left transition-all">
                    <div class="flex items-center gap-2 text-slate-700 font-bold text-sm">
                        <i class="ph-fill ph-wrench text-lg"></i> Booking Servis HP
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Dapatkan nomor nota antrean servis lebih cepat.</p>
                </button>
            </div>

            <form action="#" method="POST" class="space-y-4">
                
                <!-- Data Pemesan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap Pemesan</label>
                        <input type="text" required placeholder="Contoh: Budi Santoso" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp (Untuk Notifikasi)</label>
                        <input type="tel" required placeholder="0812-3456-7890" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <!-- ================= BAGIAN KHUSUS BOOKING PRODUK ================= -->
                <div id="section-produk" class="space-y-4 pt-2 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Produk Aksesori / Sparepart</label>
                            <select class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                                <option>Casing iPhone 13 Pro Clear — Rp 45.000 (Stok: 12)</option>
                                <option>Adaptor Charger 20W Type-C — Rp 120.000 (Stok: 2)</option>
                                <option>Tempered Glass Samsung S23 — Rp 35.000 (Stok: 8)</option>
                                <option>Kabel Data Type-C Fast Charging — Rp 25.000 (Stok: 24)</option>
                                <option>LCD Original iPhone 11 — Rp 650.000 (Stok: 3)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Unit</label>
                            <input type="number" min="1" max="5" value="1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rencana Jam Pengambilan ke Toko</label>
                        <input type="datetime-local" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>

                    <div class="bg-teal-50/70 border border-teal-100 rounded-xl p-3.5 flex items-start gap-2.5">
                        <i class="ph-fill ph-clock text-primary text-lg flex-shrink-0 mt-0.5"></i>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Stok akan dikunci otomatis selama <span class="font-bold text-slate-800">1x24 jam</span>. Pembayaran dilakukan langsung di kasir toko saat pengambilan barang.
                        </p>
                    </div>
                </div>

                <!-- ================= BAGIAN KHUSUS BOOKING SERVIS HP ================= -->
                <div id="section-servis" class="space-y-4 pt-2 border-t border-slate-100 hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Merk & Tipe HP</label>
                            <input type="text" placeholder="Contoh: iPhone 13 Pro / Samsung A52" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Kerusakan</label>
                            <select class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                                <option>Ganti LCD / Layar Pecah</option>
                                <option>Ganti Baterai Drop / Kembung</option>
                                <option>Konektor Cas / Tidak Mengisi</option>
                                <option>Mati Total / Kena Air (Darurat)</option>
                                <option>Software / Bootloop / Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Detail Keluhan Kerusakan</label>
                        <textarea rows="3" placeholder="Jelaskan kronologi atau gejala kerusakan perangkat..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary"></textarea>
                    </div>

                    <!-- Checkbox Prioritas / Darurat -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/80 cursor-pointer">
                        <input type="checkbox" class="mt-0.5 rounded text-warning focus:ring-warning">
                        <div>
                            <span class="text-xs font-bold text-amber-900 block">Penanganan Darurat / Express (Prioritas Utama)</span>
                            <span class="text-[11px] text-amber-800">Khusus HP mati total, kena air, atau kebutuhan mendesak agar didahulukan di antrean teknisi.</span>
                        </div>
                    </label>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Tambahan (Opsional)</label>
                    <input type="text" placeholder="Contoh: Warna casing bening / sekalian pasang tempered glass" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-white py-3.5 rounded-xl font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                        <i class="ph-bold ph-check-circle text-lg"></i> Konfirmasi Booking Sekarang
                    </button>
                </div>

            </form>
        </div>
    </main>

    <script>
        function setBookingType(type) {
            const btnProduk = document.getElementById('btn-type-produk');
            const btnServis = document.getElementById('btn-type-servis');
            const secProduk = document.getElementById('section-produk');
            const secServis = document.getElementById('section-servis');

            if (type === 'produk') {
                secProduk.classList.remove('hidden');
                secServis.classList.add('hidden');
                btnProduk.className = 'p-3.5 rounded-2xl border-2 border-primary bg-teal-50/60 text-left transition-all';
                btnServis.className = 'p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 text-left transition-all';
            } else {
                secProduk.classList.add('hidden');
                secServis.classList.remove('hidden');
                btnServis.className = 'p-3.5 rounded-2xl border-2 border-primary bg-teal-50/60 text-left transition-all';
                btnProduk.className = 'p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 text-left transition-all';
            }
        }
    </script>
</body>
</html>