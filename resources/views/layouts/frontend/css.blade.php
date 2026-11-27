<!-- =========================================================
     PENGATURAN GAYA, FONT, DAN TAILWIND
========================================================== -->
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Orbitron:wght@700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

<!-- Konfigurasi Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    display: ['Plus Jakarta Sans', 'sans-serif'],
                    rog: ['Orbitron', 'sans-serif'],
                },
                colors: {
                    primary: '#14B8A6',
                    primaryHover: '#0f9485',
                    accent: '#FFB5A7',
                    success: '#10B981',
                    warning: '#F59E0B',
                    danger: '#EF4444',
                    background: '#F8FAFC',
                }
            }
        }
    }
</script>

<!-- Phosphor Icons -->
<script src="https://unpkg.com/@phosphor-icons/web"></script>

<!-- Memanggil File CSS Custom dari Public -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
