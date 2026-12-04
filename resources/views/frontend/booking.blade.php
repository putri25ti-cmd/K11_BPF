<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Produk - AsiaPhone</title>

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Tailwind CSS -->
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
                        primary: '#14B8A6', /* Turquoise */
                        primaryHover: '#0f9485',
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 font-sans text-slate-800 bg-[#F8FAFC] relative">

    <!-- Tombol Kembali (Kiri Atas) -->
    <a href="{{ route('home') }}" class="absolute top-6 left-6 z-20 bg-primary hover:bg-primaryHover text-white transition-all flex items-center gap-2 text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:shadow-md hover:-translate-y-0.5">
        <i class="ph-bold ph-arrow-left text-lg"></i> Kembali ke Beranda
    </a>

    <!-- Container Utama Form Booking (Diperlebar menjadi max-w-2xl) -->
    <div class="w-full max-w-2xl mt-12 sm:mt-0">

        <!-- Logo AsiaPhone -->
        <div class="mb-6 flex items-center justify-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm">
                <i class="ph-fill ph-device-mobile text-2xl"></i>
            </div>
            <span class="font-display font-bold text-2xl text-slate-800">Asia<span class="text-primary">Phone</span></span>
        </div>

        <!-- Kotak Form Booking -->
        <div class="bg-white rounded-[1.5rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-6 sm:p-10 relative overflow-hidden">

            <!-- Header -->
            <div class="text-center mb-8 mt-2">
                <h1 class="font-display text-2xl font-bold text-slate-800">Booking Produk</h1>
                <p class="text-sm text-slate-500 mt-1.5">Kunci stok incaranmu selama 1x24 jam sebelum bayar di toko.</p>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="ph-fill ph-check-circle text-xl text-emerald-600 flex-shrink-0"></i>
                    <p class="text-sm">{!! session('success') !!}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('booking.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Baris 1: Nama & WhatsApp -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pelanggan</label>
                        <input type="text" value="{{ Auth::user()->name }}" readonly
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-500 outline-none cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. WhatsApp</label>
                        <input type="tel" value="{{ Auth::user()->pelanggan->nomor_hp ?? '-' }}" readonly
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-500 outline-none cursor-not-allowed">
                    </div>
                </div>

                <!-- Baris 2: Produk & Jumlah (Diubah porsinya agar produk lebih lebar) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                    <!-- Produk mengambil 2/3 ruang (col-span-2) -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Produk Dipesan</label>
                        <select id="produk" name="produk_id" required
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all cursor-pointer">
                            <option value="" data-price="0" disabled {{ !request('produk') ? 'selected' : '' }}>
                                -- Pilih Produk --
                            </option>
                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    data-price="{{ $produk->harga }}"
                                    data-nama="{{ $produk->nama_produk }}">
                                    {{ $produk->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Jumlah mengambil 1/3 ruang -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" max="10" value="1" required
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 font-medium focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all">
                    </div>
                </div>

                <!-- Total Harga -->
                <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 flex justify-between items-center mt-2">
                    <span class="text-sm font-semibold text-slate-700">Total Pembayaran:</span>
                    <span id="total-harga" class="text-xl font-extrabold text-primary">Rp 0</span>
                    <input type="hidden" name="total_harga" id="input-total-harga" value="0">
                </div>

                <!-- Info Pembayaran -->
                <div class="bg-teal-50/50 border border-teal-100 rounded-xl p-4 flex items-start gap-3">
                    <i class="ph-fill ph-info text-primary text-xl mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pembayaran sebesar total harga di atas dilakukan <b>langsung di kasir toko</b>. Tunjukkan Nomor Pesanan yang akan Anda dapatkan setelah klik tombol di bawah.
                    </p>
                </div>

                <!-- Tombol Konfirmasi -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-primary hover:bg-primaryHover text-white py-3.5 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-primary/20 hover:shadow-xl hover:-translate-y-0.5">
                        <i class="ph-bold ph-check-circle text-lg"></i> Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Kalkulasi -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const productSelect = document.getElementById('produk');
            const jumlahInput = document.getElementById('jumlah');
            const displayTotal = document.getElementById('total-harga');
            const inputTotal = document.getElementById('input-total-harga');

            if (!productSelect || !jumlahInput) return;

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(angka);
            }

            function calculateTotal() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                if (!selectedOption) return;

                const price = parseInt(selectedOption.getAttribute('data-price') || 0, 10);
                const qty = Math.max(1, parseInt(jumlahInput.value || 1, 10));
                const total = price * qty;

                if (displayTotal) displayTotal.innerText = formatRupiah(total);
                if (inputTotal) inputTotal.value = total;
            }

            const urlParams = new URLSearchParams(window.location.search);
            const produkNameURL = urlParams.get('produk');
            const qtyURL = urlParams.get('qty');

            if (produkNameURL) {
                const target = produkNameURL.trim().toLowerCase();
                Array.from(productSelect.options).forEach(option => {
                    const namaOpt = (option.getAttribute('data-nama') || option.text).trim().toLowerCase();
                    if (namaOpt === target || namaOpt.includes(target)) {
                        option.selected = true;
                    }
                });
            }

            if (qtyURL) {
                jumlahInput.value = parseInt(qtyURL, 10) || 1;
            }

            calculateTotal();
            productSelect.addEventListener('change', calculateTotal);
            jumlahInput.addEventListener('input', calculateTotal);
        });
    </script>
</body>
</html>
