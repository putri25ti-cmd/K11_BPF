<!doctype html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'AdminLTE 4 | AsiaPhone')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />

    <!-- Panggil CSS -->
    @include('layouts.admin.css')

    <!-- Tambahan CSS Khusus Halaman (Jika ada) -->
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <!-- Panggil Header -->
        @include('layouts.admin.header')

        <!-- Panggil Sidebar -->
        @include('layouts.admin.sidebar')

        <!-- Tempat Konten Utama Disisipkan -->
        <main class="app-main">
            @yield('content')
        </main>

        <!-- Panggil Footer -->
        @include('layouts.admin.footer')

    </div>

    <!-- Panggil JS Utama -->
    @include('layouts.admin.js')

    <!-- Tambahan JS Khusus Halaman (Jika ada) -->
    @stack('scripts')
</body>

</html>
