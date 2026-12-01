
document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            // Jika menu saat ini sedang tersembunyi (hidden)
            if (mobileMenu.classList.contains('hidden')) {
                // Hapus class hidden dulu agar elemen masuk ke dalam layar
                mobileMenu.classList.remove('hidden');

                // Beri jeda sangat sebentar agar browser sempat merender transisinya
                setTimeout(() => {
                    mobileMenu.classList.remove('opacity-0', '-translate-y-2');
                    mobileMenu.classList.add('opacity-100', 'translate-y-0');
                }, 10);
            }
            // Jika menu sedang terbuka
            else {
                // Mulai transisi memudar dan naik ke atas
                mobileMenu.classList.remove('opacity-100', 'translate-y-0');
                mobileMenu.classList.add('opacity-0', '-translate-y-2');

                // Tunggu 300ms (sesuai durasi transisi) sebelum menyembunyikan elemen sepenuhnya
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
            }
        });
    }
});

// ==========================================
// UNTUK HALAMAN HOME: Redirect ke Booking
// ==========================================
function bookProduct(productName) {
    window.location.href = "/booking?produk=" + encodeURIComponent(productName);
}

