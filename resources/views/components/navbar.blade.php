<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-capitalize m-0 d-flex align-items-center" href="#">
            Dashboard Pengawasan KNMP
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <a class="nav-link fw-semibold {{ request()->is('map*') ? 'active text-primary' : '' }}"
                        href="{{ route('sebaran_knmp.index') }}">
                        <i class="bi bi-map me-1"></i> Sebaran KNMP
                    </a>
                </li>
                <li class="nav-item me-2">
                    <a class="nav-link fw-semibold {{ request()->is('master-work*') ? 'active text-primary' : '' }}"
                        href="{{ route('master_pekerjaan.index') }}">
                        <i class="bi bi-database me-1"></i> Master Pekerjaan
                    </a>
                </li>
                <li class="nav-item me-2">
                    <a class="nav-link fw-semibold {{ request()->is('master-work*') ? 'active text-primary' : '' }}"
                        href="{{ route('master_pekerjaan.index') }}">
                        <i class="bi bi-layers me-1"></i> Master Tahapan
                    </a>
                </li>
                <li class="nav-item me-2">
                    <a class="nav-link fw-semibold {{ request()->is('input-rencana*') ? 'active text-primary' : '' }}"
                        href="{{ route('kontrak_utama.index') }}">
                        <i class="bi bi-calendar-event me-1"></i> Input Rencana
                    </a>
                </li>
                <li class="nav-item me-2">
                    <a class="nav-link fw-semibold {{ request()->is('input-realisasi*') ? 'active text-primary' : '' }}"
                        href="/input-realisasi">
                        <i class="bi bi-clipboard-check me-1"></i> Input Realisasi
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
