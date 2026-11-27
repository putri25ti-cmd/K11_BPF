<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asia Phone - Toko & Servis HP</title>

    <!-- Memanggil CSS -->
    @include('layouts.frontend.css')
</head>

<body class="font-sans text-slate-800 antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    @include('layouts.frontend.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('layouts.frontend.footer')

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 max-w-xs">
            <i class="ph-fill ph-check-circle text-success text-xl flex-shrink-0"></i>
            <div>
                <p class="text-xs font-semibold" id="toast-title">Berhasil</p>
                <p class="text-[11px] text-slate-300" id="toast-desc">Tindakan selesai.</p>
            </div>
        </div>
    </div>

    <!-- Memanggil JS -->
    @include('layouts.frontend.js')

    <!-- Tambahan script khusus per halaman -->
    @stack('scripts')
</body>
</html>
