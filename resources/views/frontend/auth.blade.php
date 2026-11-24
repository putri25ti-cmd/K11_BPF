<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Daftar - Asia Phone</title>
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
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="font-sans bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col justify-center py-10 px-4">

    <div class="max-w-md w-full mx-auto">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-2.5 mb-6">
            <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm">
                <i class="ph-fill ph-device-mobile text-2xl"></i>
            </div>
            <span class="font-display font-bold text-2xl text-slate-800 tracking-tight">Asia<span class="text-primary">Phone</span></span>
        </a>

        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8">
            
            <!-- Tab Switcher Login / Daftar -->
            <div class="grid grid-cols-2 bg-slate-100 p-1 rounded-xl mb-6">
                <button type="button" id="tab-login" onclick="switchAuthTab('login')" class="py-2 text-sm font-semibold rounded-lg bg-white text-slate-800 shadow-sm transition-all">
                    Masuk
                </button>
                <button type="button" id="tab-register" onclick="switchAuthTab('register')" class="py-2 text-sm font-medium rounded-lg text-slate-500 hover:text-slate-800 transition-all">
                    Daftar Baru
                </button>
            </div>

            <!-- ================= FORM LOGIN ================= -->
            <form id="form-login" action="#" method="POST" class="space-y-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-slate-800">Selamat Datang Kembali</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Masuk untuk memantau servis atau kelola booking aksesori.</p>
                </div>

                <!-- Pilihan Akses Role -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Masuk Sebagai</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="pelanggan" class="peer sr-only" checked>
                            <div class="p-2.5 rounded-xl border border-slate-200 peer-checked:border-primary peer-checked:bg-teal-50/60 flex items-center gap-2 text-xs font-semibold text-slate-700 peer-checked:text-primary transition-all">
                                <i class="ph-fill ph-user text-base"></i> Pelanggan
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="teknisi" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-slate-200 peer-checked:border-primary peer-checked:bg-teal-50/60 flex items-center gap-2 text-xs font-semibold text-slate-700 peer-checked:text-primary transition-all">
                                <i class="ph-fill ph-wrench text-base"></i> Teknisi
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email / No. WhatsApp</label>
                    <div class="relative">
                        <i class="ph ph-envelope-simple absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="text" required placeholder="contoh@email.com / 0812..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                        <a href="#" class="text-xs text-primary hover:underline font-medium">Lupa sandi?</a>
                    </div>
                    <div class="relative">
                        <i class="ph ph-lock-simple absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="password" required placeholder="••••••••" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-white py-3 rounded-xl font-semibold text-sm shadow-sm transition-all flex items-center justify-center gap-2 mt-2">
                    <i class="ph-bold ph-sign-in text-base"></i> Masuk Sekarang
                </button>
            </form>

            <!-- ================= FORM DAFTAR ================= -->
            <form id="form-register" action="#" method="POST" class="space-y-4 hidden">
                <div>
                    <h2 class="font-display text-xl font-bold text-slate-800">Buat Akun Pelanggan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar gratis untuk mengunci stok barang selama 1x24 jam.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <i class="ph ph-user absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="text" required placeholder="Masukkan nama lengkap" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp Aktif</label>
                    <div class="relative">
                        <i class="ph ph-whatsapp-logo absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="tel" required placeholder="0812-3456-7890" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <i class="ph ph-envelope-simple absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="email" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Buat Kata Sandi</label>
                    <div class="relative">
                        <i class="ph ph-lock-simple absolute left-3.5 top-3 text-slate-400 text-lg"></i>
                        <input type="password" required placeholder="Minimal 8 karakter" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/25 focus:border-primary">
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-primary text-white py-3 rounded-xl font-semibold text-sm shadow-sm transition-all flex items-center justify-center gap-2 mt-2">
                    <i class="ph-bold ph-user-plus text-base"></i> Daftar Akun
                </button>
            </form>

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-primary transition-colors">
                <i class="ph ph-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        function switchAuthTab(tab) {
            const loginForm = document.getElementById('form-login');
            const regForm = document.getElementById('form-register');
            const tabLogin = document.getElementById('tab-login');
            const tabReg = document.getElementById('tab-register');

            if (tab === 'login') {
                loginForm.classList.remove('hidden');
                regForm.classList.add('hidden');
                tabLogin.className = 'py-2 text-sm font-semibold rounded-lg bg-white text-slate-800 shadow-sm transition-all';
                tabReg.className = 'py-2 text-sm font-medium rounded-lg text-slate-500 hover:text-slate-800 transition-all';
            } else {
                loginForm.classList.add('hidden');
                regForm.classList.remove('hidden');
                tabReg.className = 'py-2 text-sm font-semibold rounded-lg bg-white text-slate-800 shadow-sm transition-all';
                tabLogin.className = 'py-2 text-sm font-medium rounded-lg text-slate-500 hover:text-slate-800 transition-all';
            }
        }
    </script>
</body>
</html>