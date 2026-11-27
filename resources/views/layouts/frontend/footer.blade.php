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
                    <i class="ph-fill ph-map-pin text-primary text-sm"></i> Jl. Utama Asia Phone No. 12 &bull;
                    <span class="text-slate-300">+62 812-3456-7890</span>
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
                    <h4
                        class="text-white font-semibold uppercase tracking-wider mb-2 md:border-r-2 md:border-primary md:pr-2 border-l-2 md:border-l-0 border-primary pl-2 md:pl-0">
                        Menu Cepat
                    </h4>
                    <div class="flex flex-wrap md:justify-end gap-4 text-slate-400 font-medium">
                        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                        <a href="{{ route('katalog') }}" class="hover:text-primary transition-colors">Katalog</a>
                        <a href="{{ route('cek-servis') }}" class="hover:text-primary transition-colors">Cek
                            Servis</a>
                    </div>
                </div>

                <div class="flex md:justify-end items-center gap-2 mt-3">
                    <a href="#"
                        class="px-2.5 py-1 rounded bg-slate-800 hover:bg-primary text-white transition-colors inline-flex items-center gap-1 border border-slate-700">
                        <i class="ph-fill ph-whatsapp-logo text-sm"></i> WhatsApp
                    </a>
                    <a href="#"
                        class="px-2.5 py-1 rounded bg-slate-800 hover:bg-primary text-white transition-colors inline-flex items-center gap-1 border border-slate-700">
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
