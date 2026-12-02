@extends('layouts.frontend.app')

@section('content')
    @php
        $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
    @endphp

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- BAGIAN 1: HEADER & PENGECEKAN STATUS SERVIS -->
            <section>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                    <div>
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
                            <i class="ph ph-arrow-left"></i> Kembali ke Beranda
                        </a>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Pengecekan & Pengajuan Servis</h1>
                        <p class="text-slate-500 mt-1">Lacak progres perbaikan perangkat atau ajukan servis baru secara
                            online.</p>
                    </div>

                    <!-- TOMBOL AJUKAN SERVIS (WAJIB LOGIN DULU) -->
                    @auth
                        <button type="button" onclick="bukaModalPengajuan()"
                            class="bg-primary hover:bg-primaryHover text-white px-5 py-3 rounded-xl font-semibold shadow-md transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="ph-bold ph-plus-circle text-xl"></i> Ajukan Servis Baru
                        </button>
                    @else
                        <a href="{{ $loginUrl }}"
                            class="bg-primary hover:bg-primaryHover text-white px-5 py-3 rounded-xl font-semibold shadow-md transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="ph-bold ph-plus-circle text-xl"></i> Ajukan Servis Baru
                        </a>
                    @endauth
                </div>

                <!-- Notifikasi Sukses / Info / Error dari Backend -->
                @if (session('success'))
                    <div id="alert-sukses-aksi"
                        class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl flex items-center justify-between gap-3 shadow-sm">
                        <div class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-emerald-600 text-2xl flex-shrink-0"></i>
                            <p class="text-emerald-800 text-sm font-medium">{{ session('success') }}</p>
                        </div>
                        <button type="button"
                            onclick="document.getElementById('alert-sukses-aksi').classList.add('hidden')"
                            class="text-emerald-700 hover:text-emerald-900">
                            <i class="ph ph-x text-lg"></i>
                        </button>
                    </div>
                @endif

                @if (session('info'))
                    <div id="alert-info-aksi"
                        class="mb-6 bg-sky-50 border-l-4 border-sky-500 p-4 rounded-r-xl flex items-center justify-between gap-3 shadow-sm">
                        <div class="flex items-center gap-3">
                            <i class="ph-fill ph-info text-sky-600 text-2xl flex-shrink-0"></i>
                            <p class="text-sky-800 text-sm font-medium">{{ session('info') }}</p>
                        </div>
                        <button type="button"
                            onclick="document.getElementById('alert-info-aksi').classList.add('hidden')"
                            class="text-sky-700 hover:text-sky-900">
                            <i class="ph ph-x text-lg"></i>
                        </button>
                    </div>
                @endif

                @if (session('success_nota'))
                    <div id="alert-sukses-pengajuan"
                        class="mb-6 bg-emerald-50 border-l-4 border-success p-4 rounded-r-xl flex items-center justify-between gap-3 shadow-sm">
                        <div class="flex items-center gap-3">
                            <i class="ph-fill ph-check-circle text-success text-2xl flex-shrink-0"></i>
                            <div>
                                <h4 class="text-emerald-900 font-semibold text-sm">Pengajuan Servis Berhasil Dikirim!</h4>
                                <p class="text-emerald-700 text-sm">Nomor Nota Anda adalah <span id="nota-baru-text"
                                        class="font-bold underline">{{ session('success_nota') }}</span>. Data sudah masuk ke
                                    sistem servis.
                                </p>
                            </div>
                        </div>
                        <button type="button"
                            onclick="document.getElementById('alert-sukses-pengajuan').classList.add('hidden')"
                            class="text-emerald-700 hover:text-emerald-900">
                            <i class="ph ph-x text-lg"></i>
                        </button>
                    </div>
                @endif

                <!-- Error Validasi Jika Ada -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl text-sm text-red-700">
                        <p class="font-semibold mb-1">Pengajuan gagal dikirim, periksa kembali input Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Card Form Pengecekan -->
                <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-200/80">
                    <form id="form-lacak" class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ph ph-magnifying-glass text-slate-400 text-xl"></i>
                            </div>
                            <input type="text" id="input-nota" required
                                class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-lg text-slate-800 uppercase focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors"
                                placeholder="Masukkan No. Nota (Contoh: TIKET-20261201-XXXX)">
                        </div>
                        <button type="submit"
                            class="bg-primary hover:bg-primaryHover text-white px-6 py-3 rounded-lg font-semibold shadow-sm transition-all flex justify-center items-center gap-2 whitespace-nowrap">
                            <i class="ph-bold ph-radar"></i> Cek Status
                        </button>
                    </form>

                    <!-- Hasil Detail Pengecekan -->
                    <div id="hasil-servis" class="hidden mt-6 pt-6 border-t border-slate-200">
                        <div class="flex flex-wrap justify-between items-start gap-2 mb-4">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Detail Nota
                                    Servis</span>
                                <h2 id="res-nota" class="text-2xl font-bold text-primary">-</h2>
                            </div>
                            <span id="res-badge"
                                class="px-3 py-1 rounded-full text-sm font-semibold bg-amber-100 text-warning">
                                -
                            </span>
                        </div>

                        <!-- Pemberitahuan Antrean Khusus Per Tiket -->
                        <div id="res-info-antrean" class="hidden mb-4 p-3.5 rounded-xl border-l-4 flex items-start gap-3 text-sm">
                            <i id="res-info-antrean-icon" class="ph-fill ph-warning-circle text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <h4 id="res-info-antrean-judul" class="font-semibold text-sm">Pemberitahuan Antrean</h4>
                                <p id="res-info-antrean-teks" class="text-xs sm:text-sm mt-0.5"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm mb-6">
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Perangkat & Keluhan</span>
                                <span id="res-device" class="font-semibold text-slate-800 mt-0.5 block">-</span>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Tanggal Pengajuan</span>
                                <span id="res-tanggal" class="font-semibold text-slate-800 mt-0.5 block">-</span>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Estimasi Biaya</span>
                                <div id="res-biaya-wrap" class="mt-0.5">
                                    <span id="res-catatan-biaya" class="text-xs text-slate-500 block"></span>
                                    <span id="res-biaya" class="font-semibold text-slate-800 block">-</span>
                                </div>
                                <div id="res-konfirmasi-aksi" class="mt-2"></div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                <span class="text-slate-400 block text-xs">Total Biaya</span>
                                <span id="res-total-biaya" class="font-bold text-emerald-700 text-base mt-0.5 block">-</span>
                            </div>
                        </div>

                        <!-- Timeline Progres (Dari Bawah ke Atas / Terbaru di Atas) -->
                        <h3 class="font-semibold text-slate-800 mb-3 text-sm">Progres Pengerjaan:</h3>
                        <ol id="res-timeline" class="relative border-l-2 border-primary/30 ml-3 space-y-4 text-sm"></ol>
                    </div>
                </div>
            </section>

            <!-- BAGIAN 2: RIWAYAT PENGAJUAN SERVIS -->
            <section>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 border-l-4 border-primary pl-3">Riwayat Pengajuan
                            Servis</h2>
                        <p class="text-sm text-slate-500 ml-4 mt-0.5">Daftar pengajuan servis perangkat yang tercatat. Klik
                            <strong>Lacak Detail</strong> untuk melihat detail progres.</p>
                    </div>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-xl shadow-slate-300/60 border-2 border-slate-200 ring-1 ring-teal-500/15 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-teal-600 to-teal-500 text-white text-xs uppercase font-bold tracking-wider">
                                    <th class="py-4 px-5 whitespace-nowrap">No. Nota</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Tanggal Pengajuan</th>
                                    <th class="py-4 px-5">Perangkat & Keluhan</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Estimasi Biaya</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Total Biaya</th>
                                    <th class="py-4 px-5 whitespace-nowrap">Status</th>
                                    <th class="py-4 px-5 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-riwayat-body" class="divide-y divide-slate-200 text-sm">
                                <!-- Diisi otomatis oleh JavaScript dari data backend -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- ================= MODAL FORMULIR PENGAJUAN SERVIS (HANYA UNTUK USER LOGIN) ================= -->
    @auth
        <div id="modal-pengajuan"
            class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg overflow-hidden">

                <div class="flex justify-between items-center px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <i class="ph-fill ph-wrench text-primary text-2xl"></i>
                        <h3 class="font-bold text-lg text-slate-800">Formulir Pengajuan Servis</h3>
                    </div>
                    <button type="button" onclick="tutupModalPengajuan()"
                        class="text-slate-400 hover:text-slate-700 p-1 rounded-lg transition-colors">
                        <i class="ph-bold ph-x text-xl"></i>
                    </button>
                </div>

                <form id="form-pengajuan-servis" action="{{ route('cek-servis.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @php
                        $pelangganAkun = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
                        $namaAkun = Auth::user()->name ?? Auth::user()->nama ?? '';
                        $noHpAkun = $pelangganAkun->nomor_hp ?? Auth::user()->nomor_hp ?? Auth::user()->no_wa ?? '';
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Pelanggan *</label>
                            <input type="text" name="nama_pelanggan" id="form-nama"
                                value="{{ $namaAkun }}" readonly required
                                class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm bg-slate-100 text-slate-600 cursor-not-allowed focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">No. WhatsApp *</label>
                            <input type="tel" name="no_wa" id="form-wa"
                                value="{{ $noHpAkun }}" {{ $noHpAkun !== '' ? 'readonly' : '' }} required
                                placeholder="Contoh: 08123456789"
                                class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm {{ $noHpAkun !== '' ? 'bg-slate-100 text-slate-600 cursor-not-allowed focus:outline-none' : 'focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary' }}">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Merek & Tipe HP *</label>
                        <input type="text" name="perangkat" id="form-perangkat" value="{{ old('perangkat') }}" required
                            placeholder="Contoh: iPhone 13 / Samsung A54"
                            class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kategori Kerusakan *</label>
                        <select name="kategori" id="form-kategori" required
                            class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                            <option value="">-- Pilih Jenis Kerusakan --</option>
                            <option value="Ganti LCD / Layar Pecah" {{ old('kategori') == 'Ganti LCD / Layar Pecah' ? 'selected' : '' }}>Ganti LCD / Layar Pecah</option>
                            <option value="Ganti Baterai" {{ old('kategori') == 'Ganti Baterai' ? 'selected' : '' }}>Ganti Baterai</option>
                            <option value="Mati Total / Mesin" {{ old('kategori') == 'Mati Total / Mesin' ? 'selected' : '' }}>Mati Total / Mesin</option>
                            <option value="Konektor Cas / Port Charging" {{ old('kategori') == 'Konektor Cas / Port Charging' ? 'selected' : '' }}>Konektor Cas / Port Charging</option>
                            <option value="Software / Bootloop" {{ old('kategori') == 'Software / Bootloop' ? 'selected' : '' }}>Software / Bootloop</option>
                            <option value="Kerusakan Lainnya" {{ old('kategori') == 'Kerusakan Lainnya' ? 'selected' : '' }}>Kerusakan Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Detail Keluhan *</label>
                        <textarea name="keluhan" id="form-keluhan" rows="3" required
                            placeholder="Ceritakan kronologi atau kondisi HP saat ini..."
                            class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" onclick="tutupModalPengajuan()"
                            class="px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition-all flex items-center gap-2">
                            <i class="ph-bold ph-paper-plane-tilt"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endauth
@endsection

<!-- ================= SCRIPT KHUSUS CEK SERVIS ================= -->
@push('scripts')
    <script>
        const daftarServis = @json($riwayatServis ?? []);
        const isAuthenticated = @json(auth()->check());
        const loginRedirectUrl = @json($loginUrl);
        const csrfToken = '{{ csrf_token() }}';
        const setujuUrlTemplate = '{{ route('cek-servis.setuju-biaya', ['id' => '__ID__']) }}';
        const tolakUrlTemplate = '{{ route('cek-servis.tolak-biaya', ['id' => '__ID__']) }}';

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

        function formatTotalBiayaTampil(item) {
            const rawTotal = item.total_biaya ?? item.totalBiaya ?? null;
            if (rawTotal !== null && rawTotal !== undefined && rawTotal !== '') {
                const angka = Number(String(rawTotal).replace(/[^\d.-]/g, ''));
                if (!Number.isNaN(angka) && angka > 0) {
                    return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
                }
            }
            return '-';
        }

        function pisahkanCatatanDanBiaya(item) {
            const rawCatatan = item.catatan_biaya || '';
            let catatanKomponen = '';
            let rentangBiaya = '';

            if (rawCatatan.includes('||')) {
                const parts = rawCatatan.split('||');
                catatanKomponen = (parts[0] || '').trim();
                rentangBiaya = (parts[1] || '').trim();
            } else if (rawCatatan.includes(' — ')) {
                const parts = rawCatatan.split(' — ');
                rentangBiaya = (parts[0] || '').trim();
                catatanKomponen = (parts[1] || '').trim();
            } else {
                rentangBiaya = rawCatatan.trim();
            }

            const biayaTampil = rentangBiaya !== ''
                ? rentangBiaya
                : (item.biaya || '-');

            return {
                catatanKomponen,
                biayaTampil
            };
        }

        function ambilNominalEstimasi(item) {
            const { biayaTampil } = pisahkanCatatanDanBiaya(item);
            if (!biayaTampil || biayaTampil === '-' || biayaTampil === 'Menunggu Diagnosa') {
                return 0;
            }

            const bersih = String(biayaTampil).replace(/\./g, '').trim();
            if (bersih === '0') {
                return 0;
            }

            const cocokAngka = bersih.match(/\d+/g);
            if (!cocokAngka || !cocokAngka.length) {
                return 0;
            }

            const daftarAngka = cocokAngka.map(n => Number(n)).filter(n => !Number.isNaN(n));
            return daftarAngka.length ? Math.max(...daftarAngka) : 0;
        }

        function ambilNominalBiaya(item) {
            const estimasiAngka = ambilNominalEstimasi(item);
            if (estimasiAngka > 0) {
                return estimasiAngka;
            }

            const { biayaTampil } = pisahkanCatatanDanBiaya(item);
            if (String(biayaTampil).trim() === '0') {
                return 0;
            }

            const rawTotal = item.total_biaya ?? item.totalBiaya ?? null;
            if (rawTotal !== null && rawTotal !== undefined && rawTotal !== '') {
                const angkaTotal = Number(String(rawTotal).replace(/[^\d.-]/g, ''));
                if (!Number.isNaN(angkaTotal) && angkaTotal > 0) {
                    return angkaTotal;
                }
            }

            return 0;
        }

        function renderKonfirmasiBiayaHtml(item) {
            const statusKonf = item.status_konfirmasi_biaya || null;
            const { catatanKomponen, biayaTampil } = pisahkanCatatanDanBiaya(item);
            const nominalBiaya = ambilNominalBiaya(item);

            const catatanAtasHtml = catatanKomponen
                ? `<div class="text-xs text-slate-500 mb-0.5 whitespace-normal max-w-[220px]">${catatanKomponen}</div>`
                : '';

            let aksiHtml = '';
            if (statusKonf === 'Menunggu Konfirmasi' && item.id && nominalBiaya > 0) {
                const actionSetuju = setujuUrlTemplate.replace('__ID__', item.id);
                const actionTolak = tolakUrlTemplate.replace('__ID__', item.id);

                aksiHtml = `
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <form action="${actionSetuju}" method="POST" class="inline">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit"
                                class="px-2.5 py-1 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                Setuju Biaya
                            </button>
                        </form>
                        <form action="${actionTolak}" method="POST" class="inline"
                            onsubmit="return confirm('Tolak estimasi biaya ini? Pengajuan servis akan ditandai Ditolak.')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit"
                                class="px-2.5 py-1 rounded-md bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-semibold transition-colors">
                                Tolak
                            </button>
                        </form>
                    </div>
                `;
            }

            return `
                ${catatanAtasHtml}
                <div class="font-semibold text-slate-800">${biayaTampil}</div>
                ${aksiHtml}
            `;
        }

        function renderTotalBiayaKolomHtml(item) {
            const totalTampil = formatTotalBiayaTampil(item);
            if (totalTampil !== '-') {
                return `<span class="font-bold text-emerald-700">${totalTampil}</span>`;
            }
            return `<span class="text-slate-400">-</span>`;
        }

        function renderStatusKolomHtml(item) {
            const statusKonf = item.status_konfirmasi_biaya || null;
            const isDitolak = item.status === 'Ditolak' || statusKonf === 'Ditolak';
            const isMenungguKonf = !isDitolak && statusKonf === 'Menunggu Konfirmasi';

            let statusLabel = item.status;
            let badgeClass = item.badgeClass;
            let dotClass = item.dotClass;
            let inlineStyle = '';

            if (isMenungguKonf) {
                statusLabel = 'Menunggu Konfirmasi';
                badgeClass = 'border border-[#cbd5e1]';
                dotClass = 'bg-[#64748b]';
                inlineStyle = 'style="background-color: #e2e8f0; color: #334155;"';
            }

            return `
                <span ${inlineStyle} class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ${badgeClass}">
                    <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span> ${statusLabel}
                </span>
            `;
        }

        function renderTabelRiwayat() {
            const tbody = document.getElementById('tabel-riwayat-body');

            if (!daftarServis.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="py-6 px-5 text-center text-slate-500">
                            Belum ada data pengajuan servis yang tercatat.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = daftarServis.map((item, index) => {
                const rowBg = index % 2 === 1 ? 'bg-slate-50/70' : 'bg-white';
                return `
                <tr class="${rowBg} hover:bg-teal-50/60 transition-colors align-top">
                    <td class="py-4 px-5 font-bold text-teal-600 whitespace-nowrap">${item.nota}</td>
                    <td class="py-4 px-5 text-slate-600 font-medium whitespace-nowrap">${item.tanggal}</td>
                    <td class="py-4 px-5">
                        <span class="font-bold text-slate-800 block">${item.perangkat}</span>
                        <span class="text-xs text-slate-500">${item.keluhan}</span>
                    </td>
                    <td class="py-4 px-5 whitespace-nowrap">
                        ${renderKonfirmasiBiayaHtml(item)}
                    </td>
                    <td class="py-4 px-5 whitespace-nowrap">
                        ${renderTotalBiayaKolomHtml(item)}
                    </td>
                    <td class="py-4 px-5 whitespace-nowrap">
                        ${renderStatusKolomHtml(item)}
                    </td>
                    <td class="py-4 px-5 text-right whitespace-nowrap">
                        <button type="button" onclick="pilihDariRiwayat('${item.nota}')" class="bg-primary hover:bg-primaryHover text-white font-semibold text-xs px-3.5 py-2 rounded-lg shadow-sm transition-all">
                            Lacak Detail
                        </button>
                    </td>
                </tr>
            `;
            }).join('');
        }

        function bukaModalPengajuan() {
            if (!isAuthenticated) {
                window.location.href = loginRedirectUrl;
                return;
            }
            const modal = document.getElementById('modal-pengajuan');
            if (modal) modal.classList.remove('hidden');
        }

        function tutupModalPengajuan() {
            const modal = document.getElementById('modal-pengajuan');
            if (modal) modal.classList.add('hidden');
        }

        document.getElementById('form-lacak').addEventListener('submit', function(e) {
            e.preventDefault();
            const kode = document.getElementById('input-nota').value.trim().toUpperCase();
            if (kode) tampilkanDetail(kode);
        });

        function pilihDariRiwayat(kode) {
            document.getElementById('input-nota').value = kode;
            tampilkanDetail(kode);
            document.getElementById('hasil-servis').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        function renderTimelineProgres(data, isDitolak, isMenungguKonf) {
            const timelineEl = document.getElementById('res-timeline');
            if (!timelineEl) return;

            const { catatanKomponen, biayaTampil } = pisahkanCatatanDanBiaya(data);
            const nominalEstimasi = ambilNominalEstimasi(data);
            const adaInfoBiaya = Boolean(
                catatanKomponen ||
                (biayaTampil && biayaTampil !== '-' && biayaTampil !== '0' && biayaTampil !== 'Menunggu Diagnosa') ||
                formatTotalBiayaTampil(data) !== '-'
            );

            const chronologicalSteps = [
                {
                    dotClass: 'bg-teal-500',
                    title: 'Pengajuan Servis Diterima',
                    desc: 'Pengajuan servis telah diterima dan unit tercatat dalam antrean Asia Phone.'
                }
            ];

            const pernahDikerjakan =
                data.status === 'Sedang Dikerjakan' ||
                data.status === 'Siap Diambil' ||
                data.status === 'Selesai' ||
                data.status_konfirmasi_biaya === 'Disetujui' ||
                isDitolak ||
                isMenungguKonf ||
                adaInfoBiaya;

            if (pernahDikerjakan) {
                chronologicalSteps.push({
                    dotClass: 'bg-amber-500',
                    title: 'Sedang Dikerjakan',
                    desc: 'Teknisi sedang mengerjakan dan memeriksa perangkat.'
                });
            }

            const pernahMenungguKonfirmasi =
                (isMenungguKonf && nominalEstimasi > 0) ||
                (data.status_konfirmasi_biaya === 'Disetujui' && nominalEstimasi > 0) ||
                isDitolak;

            if (pernahMenungguKonfirmasi) {
                chronologicalSteps.push({
                    dotClass: 'bg-[#64748b]',
                    title: 'Menunggu Konfirmasi',
                    desc: 'Estimasi biaya telah dikirim dan menunggu persetujuan pelanggan untuk melanjutkan servis.'
                });
            }

            if (!isMenungguKonf) {
                if (data.status_konfirmasi_biaya === 'Disetujui') {
                    chronologicalSteps.push({
                        dotClass: 'bg-emerald-500',
                        title: 'Biaya Disetujui',
                        desc: 'Konfirmasi biaya telah disetujui, teknisi melanjutkan pengerjaan perangkat.'
                    });
                }

                if (isDitolak) {
                    chronologicalSteps.push({
                        dotClass: 'bg-red-500',
                        title: 'Ditolak',
                        desc: 'Konfirmasi biaya ditolak, proses servis dihentikan.'
                    });
                }

                if (!isDitolak && (data.status === 'Siap Diambil' || data.status === 'Selesai')) {
                    chronologicalSteps.push({
                        dotClass: 'bg-sky-500',
                        title: 'Siap Diambil',
                        desc: 'Perbaikan telah selesai, perangkat sudah siap diambil di toko.'
                    });
                }

                if (!isDitolak && data.status === 'Selesai') {
                    chronologicalSteps.push({
                        dotClass: 'bg-emerald-600',
                        title: 'Selesai',
                        desc: 'Perangkat telah selesai diservis dan diserahkan.'
                    });
                }
            }

            const bottomToTopSteps = [...chronologicalSteps].reverse();

            timelineEl.innerHTML = bottomToTopSteps.map((step) => `
                <li class="ml-4">
                    <div class="absolute w-3 h-3 ${step.dotClass} rounded-full -left-[7px] mt-1.5"></div>
                    <p class="font-semibold text-slate-800">${step.title}</p>
                    <p class="text-slate-500 text-xs">${step.desc}</p>
                </li>
            `).join('');
        }

        function tampilkanDetail(kode) {
            const hasilBox = document.getElementById('hasil-servis');
            const ditemukan = daftarServis.find(item => (item.nota || '').toUpperCase() === kode);

            const data = ditemukan ? {
                id: ditemukan.id,
                device: ditemukan.perangkat + ' - ' + ditemukan.keluhan,
                tanggal: ditemukan.tanggal,
                status: ditemukan.status,
                status_prioritas: ditemukan.status_prioritas || null,
                biaya: ditemukan.biaya,
                total_biaya: ditemukan.total_biaya ?? ditemukan.totalBiaya ?? null,
                catatan_biaya: ditemukan.catatan_biaya || '',
                status_konfirmasi_biaya: ditemukan.status_konfirmasi_biaya || null,
                keterangan: ditemukan.keterangan,
                badgeClass: ditemukan.badgeClass,
                dotClass: ditemukan.dotClass
            } : {
                id: null,
                device: 'Perangkat Tidak Ditemukan (' + kode + ')',
                tanggal: '-',
                status: 'Nota Tidak Terdaftar',
                status_prioritas: null,
                biaya: '-',
                total_biaya: null,
                catatan_biaya: '',
                status_konfirmasi_biaya: null,
                keterangan: 'Pastikan nomor nota yang Anda masukkan sudah benar.',
                badgeClass: 'bg-red-100 text-red-700 border border-red-200',
                dotClass: 'bg-red-500'
            };

            const { catatanKomponen, biayaTampil } = pisahkanCatatanDanBiaya(data);
            const totalBiayaTampil = formatTotalBiayaTampil(data);
            const nominalBiayaDetail = ambilNominalBiaya(data);
            const isDitolak = data.status === 'Ditolak' || data.status_konfirmasi_biaya === 'Ditolak';
            const isMenungguKonf = !isDitolak && data.status_konfirmasi_biaya === 'Menunggu Konfirmasi';
            const statusTampil = isDitolak ? 'Ditolak' : (isMenungguKonf ? 'Menunggu Konfirmasi' : data.status);

            const infoAntreanBox = document.getElementById('res-info-antrean');
            const infoAntreanIcon = document.getElementById('res-info-antrean-icon');
            const infoAntreanJudul = document.getElementById('res-info-antrean-judul');
            const infoAntreanTeks = document.getElementById('res-info-antrean-teks');
            const sudahBerakhir = data.status === 'Selesai' || data.status === 'Ditolak' || isDitolak;

            if (!sudahBerakhir && data.status_prioritas === 'Prioritas Rendah') {
                infoAntreanBox.className = 'mb-4 p-3.5 rounded-xl bg-amber-50 border-l-4 border-amber-500 text-amber-900 flex items-start gap-3 text-sm';
                infoAntreanIcon.className = 'ph-fill ph-warning-circle text-amber-600 text-xl flex-shrink-0 mt-0.5';
                infoAntreanJudul.textContent = 'Pemberitahuan Antrean';
                infoAntreanTeks.textContent = 'Giliran pengerjaan unit ini dapat bergeser karena terdapat antrean prioritas pada jalur servis.';
                infoAntreanBox.classList.remove('hidden');
            } else if (!sudahBerakhir && data.status_prioritas === 'Prioritas Tinggi') {
                infoAntreanBox.className = 'mb-4 p-3.5 rounded-xl bg-teal-50 border-l-4 border-teal-500 text-teal-900 flex items-start gap-3 text-sm';
                infoAntreanIcon.className = 'ph-fill ph-lightning text-teal-600 text-xl flex-shrink-0 mt-0.5';
                infoAntreanJudul.textContent = 'Status Jalur Prioritas';
                infoAntreanTeks.textContent = 'Unit ini tercatat pada jalur antrean prioritas sehingga prosesnya mengikuti urutan prioritas yang berlaku.';
                infoAntreanBox.classList.remove('hidden');
            } else {
                infoAntreanBox.classList.add('hidden');
            }

            document.getElementById('res-nota').textContent = kode;
            document.getElementById('res-device').textContent = data.device;
            document.getElementById('res-tanggal').textContent = data.tanggal;
            document.getElementById('res-catatan-biaya').textContent = catatanKomponen;
            document.getElementById('res-biaya').textContent = biayaTampil;
            document.getElementById('res-total-biaya').textContent = totalBiayaTampil;
            document.getElementById('res-konfirmasi-aksi').innerHTML = (isMenungguKonf && data.id && nominalBiayaDetail > 0)
                ? `
                    <div class="flex flex-wrap gap-1.5">
                        <form action="${setujuUrlTemplate.replace('__ID__', data.id)}" method="POST" class="inline">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="px-2.5 py-1 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                Setuju Biaya
                            </button>
                        </form>
                        <form action="${tolakUrlTemplate.replace('__ID__', data.id)}" method="POST" class="inline"
                            onsubmit="return confirm('Tolak estimasi biaya ini? Pengajuan servis akan ditandai Ditolak.')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="px-2.5 py-1 rounded-md bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-semibold transition-colors">
                                Tolak
                            </button>
                        </form>
                    </div>
                `
                : '';

            renderTimelineProgres(data, isDitolak, isMenungguKonf);

            const badge = document.getElementById('res-badge');
            badge.textContent = statusTampil;
            if (isMenungguKonf) {
                badge.className = 'px-3 py-1 rounded-full text-sm font-semibold border border-[#cbd5e1]';
                badge.style.backgroundColor = '#e2e8f0';
                badge.style.color = '#334155';
            } else if (isDitolak) {
                badge.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-rose-100 text-rose-800 border border-rose-200';
                badge.style.backgroundColor = '';
                badge.style.color = '';
            } else {
                badge.className = `px-3 py-1 rounded-full text-sm font-semibold ${data.badgeClass}`;
                badge.style.backgroundColor = '';
                badge.style.color = '';
            }

            hasilBox.classList.remove('hidden');
        }
    </script>
@endpush
