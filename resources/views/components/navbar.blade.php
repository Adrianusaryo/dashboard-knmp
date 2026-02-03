<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a class="sidebar-brand d-flex flex-column align-items-center text-center" href="#">
            <div class="logo-wrapper mb-2">
                <img src="{{ asset('image/logo1.png') }}" alt="Logo KNMP" style="height: 60px; width: auto;">
            </div>
            <span>Dashboard</span>
            <small class="text-muted fw-light">Pengawasan KNMP</small>
        </a>
    </div>

    <div class="sidebar-nav">
        <div class="text-uppercase text-muted fw-semibold mb-2 small px-3 custom-sidebar-tag">Menu Utama</div>

        <a href="{{ route('sebaran_knmp.index') }}" class="nav-custom-link {{ request()->is('map*') ? 'active' : '' }}">
            <i class="bi bi-map"></i> Sebaran KNMP
        </a>

        <div class="text-uppercase text-muted fw-semibold mt-4 mb-2 small px-3 custom-sidebar-tag">Master Data
        </div>

        <a href="{{ route('master_pekerjaan.index') }}"
            class="nav-custom-link {{ request()->is('master-work*') ? 'active' : '' }}">
            <i class="bi bi-database"></i> Master Pekerjaan
        </a>

        <a href="{{ route('master_period.index') }}"
            class="nav-custom-link {{ request()->is('master-period*') ? 'active' : '' }}">
            <i class="bi bi-layers"></i> Master Tahapan
        </a>

        <div class="text-uppercase text-muted fw-semibold mt-4 mb-2 small px-3 custom-sidebar-tag">Pengawasan
        </div>

        <a href="{{ route('kontrak_utama.index') }}"
            class="nav-custom-link {{ request()->is('kontrak-utama*') || request()->is('input-rencana*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i>Rencana
        </a>

        <a href="{{ route('realisasi.index') }}"
            class="nav-custom-link {{ request()->is('input-realisasi*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i>Realisasi
        </a>

        <form method="POST" action="{{ route('destroy') }}" class="d-inline">
            @csrf
            <button type="submit"
                class="nav-custom-link border-0 bg-transparent {{ request()->is('kontrak-utama*') || request()->is('input-rencana*') ? 'active' : '' }}">
                <i class="bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </div>
</aside>
