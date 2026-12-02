<nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 whitespace-nowrap">
                <div
                    class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm flex-shrink-0">
                    <i class="ph-fill ph-device-mobile text-xl"></i>
                </div>
                <span class="font-display font-bold text-xl text-slate-800 tracking-tight">Asia<span
                        class="text-primary">Phone</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-slate-500 hover:text-slate-900 font-medium' }} text-sm transition-colors whitespace-nowrap">Beranda</a>
                <a href="{{ route('katalog') }}"
                    class="{{ request()->routeIs('katalog') ? 'text-primary font-semibold' : 'text-slate-500 hover:text-slate-900 font-medium' }} text-sm transition-colors whitespace-nowrap">Katalog</a>
                <a href="{{ route('cek-servis') }}"
                    class="{{ request()->routeIs('cek-servis') ? 'text-primary font-semibold' : 'text-slate-500 hover:text-slate-900 font-medium' }} text-sm transition-colors whitespace-nowrap">Cek
                    Servis</a>
                @auth
                    <a href="{{ route('pesanan.saya') }}"
                        class="{{ request()->routeIs('pesanan.saya') ? 'text-primary font-semibold' : 'text-slate-500 hover:text-slate-900 font-medium' }} text-sm transition-colors whitespace-nowrap">Pesanan
                        Saya</a>
                @endauth
            </div>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}"
                        class="bg-slate-900 hover:bg-primary text-white px-4 py-2 rounded-xl font-semibold text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
                        <i class="ph ph-sign-in text-base"></i> Masuk / Daftar
                    </a>
                @else
                    <form action="{{ route('auth.logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit"
                            class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-xl font-semibold text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
                            <i class="ph ph-sign-out text-base"></i> Keluar ({{ Auth::user()->name }})
                        </button>
                    </form>
                @endguest
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="ph ph-list text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu"
        class="hidden opacity-0 -translate-y-2 transition-all duration-300 ease-in-out transform origin-top md:hidden bg-white border-t border-slate-100 px-4 pt-2 pb-4 space-y-1.5">
        <a href="{{ route('home') }}"
            class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50' }} text-sm transition-colors">Beranda</a>
        <a href="{{ route('katalog') }}"
            class="block px-3 py-2 rounded-lg {{ request()->routeIs('katalog') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50' }} text-sm transition-colors">Katalog</a>
        <a href="{{ route('cek-servis') }}"
            class="block px-3 py-2 rounded-lg {{ request()->routeIs('cek-servis') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50' }} text-sm transition-colors">Cek
            Servis</a>
        @auth
            <a href="{{ route('pesanan.saya') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('pesanan.saya') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50' }} text-sm transition-colors">Pesanan
                Saya</a>
        @endauth
        <div class="pt-2">
            @guest
                <a href="{{ route('login') }}"
                    class="w-full bg-slate-900 text-white py-2.5 rounded-xl font-semibold text-sm flex justify-center items-center gap-2 transition-colors hover:bg-primary">
                    <i class="ph ph-sign-in text-base"></i> Masuk / Daftar
                </a>
            @else
                <form action="{{ route('auth.logout') }}" method="POST" class="w-full m-0 p-0">
                    @csrf
                    <button type="submit"
                        class="w-full bg-rose-500 hover:bg-rose-600 text-white py-2.5 rounded-xl font-semibold text-sm flex justify-center items-center gap-2 transition-colors">
                        <i class="ph ph-sign-out text-base"></i> Keluar ({{ Auth::user()->name }})
                    </button>
                </form>
            @endguest
        </div>
    </div>

    <!-- SCRIPT PENGGERAK AGAR TOMBOL BERFUNGSI -->
    <script>
        (function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (!btn || !menu || btn.dataset.bound) return;
            btn.dataset.bound = 'true';

            btn.addEventListener('click', function() {
                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden');
                    setTimeout(() => {
                        menu.classList.remove('opacity-0', '-translate-y-2');
                        menu.classList.add('opacity-100', 'translate-y-0');
                    }, 10);
                } else {
                    menu.classList.remove('opacity-100', 'translate-y-0');
                    menu.classList.add('opacity-0', '-translate-y-2');
                    setTimeout(() => {
                        menu.classList.add('hidden');
                    }, 300);
                }
            });
        })();
    </script>
</nav>
