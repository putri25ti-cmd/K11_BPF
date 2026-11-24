<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status & Pengajuan Servis - Asia Phone</title>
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
                font-size: 17px; /* Membesarkan seluruh skala Tailwind secara proporsional */
            }
        }
        @media (min-width: 1920px) {
            html {
                font-size: 18.5px; /* Layar Full HD lebar / monitor eksternal */
            }
        }
    </style>
</head>
<body class="font-sans text-slate-800 bg-[#F1F5F9] antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- ================= CLEAN STICKY NAVBAR ================= -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
        <!-- DISERAGAMKAN: menggunakan max-w-7xl sama seperti main dan footer -->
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
                    <a href="{{ route('home') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Beranda</a>
                    <a href="{{ route('katalog') }}" class="text-slate-500 hover:text-slate-900 font-medium text-sm transition-colors whitespace-nowrap">Katalog</a>
                    <a href="{{ route('cek-servis') }}" class="text-primary font-semibold text-sm whitespace-nowrap">Cek Servis</a>
                </div>

                <!-- Action Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('katalog') }}" class="relative p-2 text-slate-500 hover:text-primary transition-colors" title="Booking Saya">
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
            <a href="{{ route('katalog') }}" class="block px-3 py-2 rounded-lg text-slate-600 font-medium text-sm">Katalog</a>
            <a href="{{ route('cek-servis') }}" class="block px-3 py-2 rounded-lg bg-primary/10 text-primary font-semibold text-sm">Cek Servis</a>
            <div class="pt-2">
                <a href="{{ route('login') }}" class="w-full bg-slate-900 text-white py-2.5 rounded-xl font-semibold text-sm flex justify-center items-center gap-2">
                    Login / Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow py-10">
        <!-- DISERAGAMKAN: max-w-7xl agar sejajar presisi dari atas sampai footer dan tidak mengecil di layar lebar -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- BAGIAN 1: HEADER & PENGECEKAN STATUS SERVIS -->
            <section>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                    <div>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
                            <i class="ph ph-arrow-left"></i> Kembali ke Beranda
                        </a>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Pengecekan & Pengajuan Servis</h1>
                        <p class="text-slate-500 mt-1">Lacak progres perbaikan perangkat atau ajukan servis baru secara online.</p>
                    </div>

                    <!-- TOMBOL BUKA FORMULIR PENGAJUAN SERVIS -->
                    <button type="button" onclick="bukaModalPengajuan()" class="bg-primary hover:bg-primaryHover text-white px-5 py-3 rounded-xl font-semibold shadow-md transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                        <i class="ph-bold ph-plus-circle text-xl"></i> Ajukan Servis Baru
                    </button>
                </div>

                <!-- Notifikasi Sukses Pengajuan -->
                <div id="alert-sukses-pengajuan" class="hidden mb-6 bg-emerald-50 border-l-4 border-success p-4 rounded-r-xl flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="ph-fill ph-check-circle text-success text-2xl flex-shrink-0"></i>
                        <div>
                            <h4 class="text-emerald-900 font-semibold text-sm">Pengajuan Servis Berhasil Dikirim!</h4>
                            <p class="text-emerald-700 text-sm">Nomor Nota Anda adalah <span id="nota-baru-text" class="font-bold underline">SRV-004</span>. Data otomatis masuk ke riwayat pengajuan.</p>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('alert-sukses-pengajuan').classList.add('hidden')" class="text-emerald-700 hover:text-emerald-900">
                        <i class="ph ph-x text-lg"></i>
                    </button>
                </div>

                <!-- Card Form Pengecekan -->
                <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-200/80">
                    <form id="form-lacak" class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ph ph-magnifying-glass text-slate-400 text-xl"></i>
                            </div>
                            <input type="text" id="input-nota" required
                                   class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-lg text-slate-800 uppercase focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors" 
                                   placeholder="Masukkan No. Nota (Contoh: SRV-001, SRV-003)">
                        </div>
                        <button type="submit" class="bg-primary hover:bg-primaryHover text-white px-6 py-3 rounded-lg font-semibold shadow-sm transition-all flex justify-center items-center gap-2 whitespace-nowrap">
                            <i class="ph-bold ph-radar"></i> Cek Status
                        </button>
                    </form>

                    <!-- Alert Banner -->
                    <div class="mt-5 bg-[#fef3c7] border-l-4 border-warning p-4 rounded-r-lg flex items-start gap-3">
                        <i class="ph-fill ph-warning-circle text-warning text-2xl flex-shrink-0"></i>
                        <div>
                            <h4 class="text-[#92400e] font-semibold text-sm">Pemberitahuan Antrean</h4>
                            <p class="text-[#b45309] text-sm mt-0.5">
                                Terdapat penanganan darurat (<span class="font-bold">Tiket #003</span>), estimasi antrean mundur 1 nomor.
                            </p>
                        </div>
                    </div>

                    <!-- Hasil Detail Pengecekan -->
                    <div id="hasil-servis" class="hidden mt-6 pt-6 border-t border-slate-200">
                        <div class="flex flex-wrap justify-between items-start gap-2 mb-4">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Detail Nota Servis</span>
                                <h2 id="res-nota" class="text-2xl font-bold text-primary">SRV-003</h2>
                            </div>
                            <span id="res-badge" class="px-3 py-1 rounded-full text-sm font-semibold bg-amber-100 text-warning">
                                Sedang Dikerjakan
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm mb-6">
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Perangkat & Keluhan</span>
                                <span id="res-device" class="font-semibold text-slate-800 mt-0.5 block">iPhone 13 Pro - Ganti LCD</span>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Tanggal Pengajuan</span>
                                <span id="res-tanggal" class="font-semibold text-slate-800 mt-0.5 block">12 Nov 2026</span>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Estimasi Biaya</span>
                                <span id="res-biaya" class="font-semibold text-slate-800 mt-0.5 block">Rp 1.450.000</span>
                            </div>
                        </div>

                        <!-- Timeline Progres -->
                        <h3 class="font-semibold text-slate-800 mb-3 text-sm">Progres Pengerjaan:</h3>
                        <ol class="relative border-l-2 border-primary/30 ml-3 space-y-4 text-sm">
                            <li class="ml-4">
                                <div class="absolute w-3 h-3 bg-primary rounded-full -left-[7px] mt-1.5"></div>
                                <p class="font-semibold text-slate-800">Pengajuan Servis Diterima</p>
                                <p class="text-slate-500 text-xs">Unit tercatat dalam sistem antrean servis Asia Phone.</p>
                            </li>
                            <li class="ml-4">
                                <div class="absolute w-3 h-3 bg-warning rounded-full -left-[7px] mt-1.5"></div>
                                <p id="res-keterangan" class="font-semibold text-slate-800">Sedang Dikerjakan Teknisi</p>
                                <p class="text-slate-500 text-xs">Status terkini dari meja teknisi.</p>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <!-- BAGIAN 2: RIWAYAT PENGAJUAN SERVIS (TABEL MENONJOL) -->
            <section>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 border-l-4 border-primary pl-3">Riwayat Pengajuan Servis</h2>
                        <p class="text-sm text-slate-500 ml-4 mt-0.5">Daftar pengajuan servis perangkat yang tercatat. Klik <strong>Lacak Detail</strong> untuk melihat detail progres.</p>
                    </div>
                </div>

                <!-- Wrapper Tabel Menonjol -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-300/60 border-2 border-slate-200 ring-1 ring-teal-500/15 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-teal-600 to-teal-500 text-white text-xs uppercase font-bold tracking-wider">
                                    <th class="py-4 px-5 whitespace-nowrap">No. Nota</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Tanggal Pengajuan</th>
                                    <th class="py-4 px-5">Perangkat & Keluhan</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Estimasi Biaya</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Status</th>
                                    <th class="py-4 px-5 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-riwayat-body" class="divide-y divide-slate-200 text-sm">
                                <!-- Diisi otomatis oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- ================= MODAL FORMULIR PENGAJUAN SERVIS ================= -->
    <div id="modal-pengajuan" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg overflow-hidden">
            
            <!-- Header Modal -->
            <div class="flex justify-between items-center px-6 py-4 bg-slate-50 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-wrench text-primary text-2xl"></i>
                    <h3 class="font-bold text-lg text-slate-800">Formulir Pengajuan Servis</h3>
                </div>
                <button type="button" onclick="tutupModalPengajuan()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg transition-colors">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>
            </div>

            <!-- Body Formulir -->
            <form id="form-pengajuan-servis" class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Pelanggan *</label>
                        <input type="text" id="form-nama" required placeholder="Contoh: Budi Santoso"
                               class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">No. WhatsApp *</label>
                        <input type="tel" id="form-wa" required placeholder="Contoh: 08123456789"
                               class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Merek & Tipe HP *</label>
                    <input type="text" id="form-perangkat" required placeholder="Contoh: iPhone 13 / Samsung A54 / Redmi Note 12"
                           class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kategori Kerusakan *</label>
                    <select id="form-kategori" required
                            class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">-- Pilih Jenis Kerusakan --</option>
                        <option value="Ganti LCD / Layar Pecah">Ganti LCD / Layar Pecah</option>
                        <option value="Ganti Baterai">Ganti Baterai</option>
                        <option value="Mati Total / Mesin">Mati Total / Mesin</option>
                        <option value="Konektor Cas / Port Charging">Konektor Cas / Port Charging</option>
                        <option value="Software / Bootloop">Software / Bootloop</option>
                        <option value="Kerusakan Lainnya">Kerusakan Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Detail Keluhan *</label>
                    <textarea id="form-keluhan" rows="3" required placeholder="Ceritakan kronologi atau kondisi HP saat ini..."
                              class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"></textarea>
                </div>

                <!-- Footer Tombol Modal -->
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalPengajuan()" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition-all flex items-center gap-2">
                        <i class="ph-bold ph-paper-plane-tilt"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>

        </div>
    </div>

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

    <!-- ================= SCRIPT LACAK & PENGAJUAN SERVIS ================= -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        let daftarServis = [
            {
                nota: 'SRV-003',
                perangkat: 'iPhone 13 Pro',
                keluhan: 'Ganti LCD Original',
                tanggal: '12 Nov 2026',
                status: 'Sedang Dikerjakan',
                biaya: 'Rp 1.450.000',
                keterangan: 'Teknisi sedang melakukan pemasangan LCD dan kalibrasi TrueTone.',
                badgeClass: 'bg-amber-100 text-amber-800 border border-amber-200',
                dotClass: 'bg-amber-500'
            },
            {
                nota: 'SRV-002',
                perangkat: 'Xiaomi Redmi Note 12',
                keluhan: 'Mati Total (IC Power)',
                tanggal: '10 Nov 2026',
                status: 'Menunggu Sparepart',
                biaya: 'Rp 350.000',
                keterangan: 'Menunggu kedatangan komponen IC Power dari supplier.',
                badgeClass: 'bg-slate-100 text-slate-700 border border-slate-200',
                dotClass: 'bg-slate-500'
            },
            {
                nota: 'SRV-001',
                perangkat: 'Samsung Galaxy S23',
                keluhan: 'Ganti Baterai',
                tanggal: '05 Nov 2026',
                status: 'Selesai & Diambil',
                biaya: 'Rp 450.000',
                keterangan: 'Perangkat telah selesai diperbaiki dan sudah diambil pelanggan.',
                badgeClass: 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                dotClass: 'bg-emerald-500'
            }
        ];

        document.addEventListener('DOMContentLoaded', function() {
            renderTabelRiwayat();

            const urlParams = new URLSearchParams(window.location.search);
            const notaDariBeranda = urlParams.get('nota');
            if (notaDariBeranda && notaDariBeranda.trim() !== '') {
                const kode = notaDariBeranda.trim().toUpperCase();
                document.getElementById('input-nota').value = kode;
                tampilkanDetail(kode);
            }
        });

        function renderTabelRiwayat() {
            const tbody = document.getElementById('tabel-riwayat-body');
            tbody.innerHTML = daftarServis.map((item, index) => {
                const rowBg = index % 2 === 1 ? 'bg-slate-50/70' : 'bg-white';
                return `
                <tr class="${rowBg} hover:bg-teal-50/60 transition-colors">
                    <td class="py-4 px-5 font-bold text-teal-600 whitespace-nowrap">${item.nota}</td>
                    <td class="py-4 px-5 text-slate-600 font-medium whitespace-nowrap">${item.tanggal}</td>
                    <td class="py-4 px-5">
                        <span class="font-bold text-slate-800 block">${item.perangkat}</span>
                        <span class="text-xs text-slate-500">${item.keluhan}</span>
                    </td>
                    <td class="py-4 px-5 font-semibold text-slate-800 whitespace-nowrap">${item.biaya}</td>
                    <td class="py-4 px-5 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ${item.badgeClass}">
                            <span class="w-1.5 h-1.5 rounded-full ${item.dotClass}"></span> ${item.status}
                        </span>
                    </td>
                    <td class="py-4 px-5 text-right whitespace-nowrap">
                        <button type="button" onclick="pilihDariRiwayat('${item.nota}')" class="bg-primary hover:bg-primaryHover text-white font-semibold text-xs px-3.5 py-2 rounded-lg shadow-sm transition-all">
                            Lacak Detail
                        </button>
                    </td>
                </tr>
            `}).join('');
        }

        function bukaModalPengajuan() {
            document.getElementById('modal-pengajuan').classList.remove('hidden');
        }

        function tutupModalPengajuan() {
            document.getElementById('modal-pengajuan').classList.add('hidden');
        }

        document.getElementById('form-pengajuan-servis').addEventListener('submit', function(e) {
            e.preventDefault();

            const nama = document.getElementById('form-nama').value.trim();
            const perangkat = document.getElementById('form-perangkat').value.trim();
            const kategori = document.getElementById('form-kategori').value;
            const keluhan = document.getElementById('form-keluhan').value.trim();

            const nomorBaru = 'SRV-00' + (daftarServis.length + 1);
            const tglHariIni = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

            daftarServis.unshift({
                nota: nomorBaru,
                perangkat: perangkat,
                keluhan: kategori + ' (' + keluhan + ')',
                tanggal: tglHariIni,
                status: 'Menunggu Pengecekan',
                biaya: 'Menunggu Diagnosa',
                keterangan: 'Pengajuan atas nama ' + nama + ' telah diterima. Silakan antar unit ke toko atau tunggu konfirmasi WA.',
                badgeClass: 'bg-teal-100 text-teal-800 border border-teal-200',
                dotClass: 'bg-teal-500'
            });

            renderTabelRiwayat();
            tutupModalPengajuan();
            this.reset();

            document.getElementById('nota-baru-text').textContent = nomorBaru;
            document.getElementById('alert-sukses-pengajuan').classList.remove('hidden');
            pilihDariRiwayat(nomorBaru);
        });

        document.getElementById('form-lacak').addEventListener('submit', function(e) {
            e.preventDefault();
            const kode = document.getElementById('input-nota').value.trim().toUpperCase();
            if (kode) tampilkanDetail(kode);
        });

        function pilihDariRiwayat(kode) {
            document.getElementById('input-nota').value = kode;
            tampilkanDetail(kode);
            document.getElementById('hasil-servis').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function tampilkanDetail(kode) {
            const hasilBox = document.getElementById('hasil-servis');
            const ditemukan = daftarServis.find(item => item.nota === kode);

            const data = ditemukan ? {
                device: ditemukan.perangkat + ' - ' + ditemukan.keluhan,
                tanggal: ditemukan.tanggal,
                status: ditemukan.status,
                biaya: ditemukan.biaya,
                keterangan: ditemukan.keterangan,
                badgeClass: ditemukan.badgeClass
            } : {
                device: 'Perangkat Tidak Ditemukan (' + kode + ')',
                tanggal: '-',
                status: 'Nota Tidak Terdaftar',
                biaya: '-',
                keterangan: 'Pastikan nomor nota yang Anda masukkan sudah benar.',
                badgeClass: 'bg-red-100 text-red-700 border border-red-200'
            };

            document.getElementById('res-nota').textContent = kode;
            document.getElementById('res-device').textContent = data.device;
            document.getElementById('res-tanggal').textContent = data.tanggal;
            document.getElementById('res-biaya').textContent = data.biaya;
            document.getElementById('res-keterangan').textContent = data.keterangan;

            const badge = document.getElementById('res-badge');
            badge.textContent = data.status;
            badge.className = `px-3 py-1 rounded-full text-sm font-semibold ${data.badgeClass}`;

            hasilBox.classList.remove('hidden');
        }
    </script>
</body>
</html>