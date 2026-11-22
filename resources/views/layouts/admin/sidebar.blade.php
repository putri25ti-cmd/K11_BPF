<aside class="app-sidebar shadow" style="background-color: #14B8A6 !important;" data-bs-theme="dark">
    <div class="sidebar-brand px-3 py-3" style="border-bottom: 2px solid rgba(255, 255, 255, 0.25);">
        <a href="{{ route('servis.index') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0"
                style="width: 36px; height: 36px;">
                <i class="bi bi-phone" style="font-size: 22px;"></i>
            </div>
            <span class="fw-bold text-white" style="font-size: 1.1rem;">
                AsiaPhone
            </span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <!-- Dasbor -->
                <li class="nav-item">
                    <a href="/dashboard"
                        class="nav-link {{ request()->is('dasbor*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('dashboard*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashbord</p>
                    </a>
                </li>

                <!-- Pelanggan -->
                <li class="nav-item">
                    <a href="/pelanggan"
                        class="nav-link {{ request()->is('pelanggan*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('pelanggan*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <!-- Produk -->
                <li class="nav-item">
                    <a href="{{ route('produk.index') }}"
                        class="nav-link {{ request()->is('produk*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('produk*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <!-- Pesanan -->
                <li class="nav-item">
                    <a href="{{ route('pesanan.index') }}"
                        class="nav-link {{ request()->is('pesanan*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('pesanan*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-cart-check"></i>
                        <p>Pesanan</p>
                    </a>
                </li>

                <!-- Servis HP -->
                <li class="nav-item">
                    <a href="{{ route('servis.index') }}"
                        class="nav-link {{ request()->is('servis*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('servis*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-tools"></i>
                        <p>Servis HP</p>
                    </a>
                </li>

                <!-- Antrean Prioritas -->
                <li class="nav-item">
                    <a href="{{ route('antrean-prioritas.index') }}"
                        class="nav-link {{ request()->is('antrean-prioritas*') ? 'active shadow-sm' : 'text-white' }}"
                        style="{{ request()->is('antrean-prioritas*') ? 'background-color: #0f766e !important; color: white !important;' : '' }}">
                        <i class="nav-icon bi bi-lightning-charge"></i>
                        <p>Antrean Prioritas</p>
                    </a>
                </li>
                
            </ul>
        </nav>
    </div>
</aside>
