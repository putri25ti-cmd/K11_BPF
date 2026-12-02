<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Booking Produk - Asia Phone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="font-sans bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-3xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white">
                    <i class="ph-fill ph-device-mobile text-lg"></i>
                </div>
                <span class="font-display font-bold text-lg text-slate-800">Asia<span
                        class="text-primary">Phone</span></span>
            </a>
            <a href="{{ route('katalog') }}"
                class="text-xs font-semibold text-slate-500 hover:text-primary flex items-center gap-1">
                <i class="ph ph-arrow-left"></i> Kembali
            </a>
        </div>
    </nav>

    <main class="max-w-2xl w-full mx-auto px-4 py-10 flex-grow">
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-teal-50 text-primary mb-4">
                <i class="ph-fill ph-shopping-bag text-2xl"></i>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-800">Booking Produk</h1>
            <p class="text-sm text-slate-500 mt-2">Kunci stok aksesori incaranmu selama 1x24 jam sebelum datang ke toko.</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">

            @if (session('success'))
                <div
                    class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-4 rounded-xl flex flex-col sm:flex-row items-center gap-3">
                    <i class="ph-fill ph-check-circle text-3xl text-emerald-600 flex-shrink-0"></i>
                    <div>
                        <p class="text-sm leading-relaxed">{!! session('success') !!}</p>
                    </div>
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

            <form action="{{ route('booking.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Data Pemesan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pelanggan</label>
                        <input type="text" value="{{ Auth::user()->name }}" readonly
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-sm text-slate-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp</label>
                        <input type="tel" value="{{ Auth::user()->pelanggan->nomor_hp ?? '-' }}" readonly
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-sm text-slate-500 cursor-not-allowed">
                    </div>
                </div>

                <!-- Pilihan Produk & Jumlah -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 border-t border-slate-100 pt-5 mt-2">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Produk Dipesan</label>
                        <select id="produk" name="produk_id" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all">
                            <option value="" data-price="0" disabled {{ !request('produk') ? 'selected' : '' }}>
                                -- Pilih Produk --
                            </option>

                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    data-price="{{ $produk->harga }}"
                                    data-nama="{{ $produk->nama_produk }}"
                                    {{ request('produk') == $produk->nama_produk ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }} — Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" max="10" value="1"
                            required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary transition-all">
                    </div>
                </div>

                <!-- Rincian Total Harga -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 mt-2 flex justify-between items-center">
                    <span class="text-sm font-medium text-slate-600">Total Harga:</span>
                    <span id="total-harga" class="text-lg font-bold text-primary">Rp 0</span>
                    <input type="hidden" name="total_harga" id="input-total-harga" value="0">
                </div>

                <div class="bg-teal-50/70 border border-teal-100 rounded-xl p-4 flex items-start gap-3 mt-2">
                    <i class="ph-fill ph-info text-primary text-xl flex-shrink-0"></i>
                    <p class="text-xs text-slate-600 leading-relaxed pt-0.5">
                        Pembayaran sebesar total harga di atas dilakukan <b>langsung di kasir toko</b>. Tunjukkan Nomor
                        Pesanan yang akan Anda dapatkan setelah klik tombol di bawah.
                    </p>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-primary hover:bg-primaryHover text-white py-4 rounded-xl font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                        <i class="ph-bold ph-check-circle text-lg"></i> Konfirmasi Booking
                    </button>
                </div>

            </form>
        </div>
    </main>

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

            if (produkNameURL) {
                const target = produkNameURL.trim().toLowerCase();
                Array.from(productSelect.options).forEach(option => {
                    const namaOpt = (option.getAttribute('data-nama') || option.text).trim().toLowerCase();
                    if (namaOpt === target || namaOpt.includes(target)) {
                        option.selected = true;
                    }
                });
            }

            calculateTotal();

            productSelect.addEventListener('change', calculateTotal);
            jumlahInput.addEventListener('input', calculateTotal);
        });
    </script>
</body>

</html>
