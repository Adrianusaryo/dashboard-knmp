@extends('layouts.app')
@section('title', 'Sebaran KNMP')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="{{ asset('css/MarkerCluster.css') }}">
    <link rel="stylesheet" href="{{ asset('css/MarkerCluster.Default.css') }}">
    <style>
        #map {
            height: 70vh;
            width: 100%;
            z-index: 1;
        }

        .map-wrapper {
            position: relative;
            overflow: hidden;
        }

        .map-offcanvas {
            position: absolute;
            top: 20px;
            right: 20px;
            bottom: 20px;
            width: 380px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            transform: translateX(calc(100% + 40px));
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border-radius: 24px;
            z-index: 1001;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .map-offcanvas.show {
            transform: translateX(0);
            opacity: 1;
            visibility: visible;
        }

        .offcanvas-header-custom {
            padding: 20px 24px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #offCanvasContent {
            padding: 24px;
            overflow-y: auto;
            flex-grow: 1;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 16px;
            margin-bottom: 12px;
            border: 1px solid #eee;
        }

        .info-icon {
            width: 35px;
            height: 35px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #2c3e50;
        }

        .info-label {
            font-size: 10px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 2px;
        }

        .info-value {
            font-weight: 600;
            color: #2d3436;
            font-size: 12px;
        }
    </style>
@endpush

@section('content')
    <div class="master-wrapper">
        <div class="row align-items-start mb-2">
            <div class="col-md-6">
                <h5 class="fw-bold">Sebaran KNMP<br>Seluruh Indonesia</h5>
            </div>
            <div class="col-md-6">
                <p class="text-muted tagline">Klik Marker Lokasi KNMP yang ada di Peta untuk melihat detail pembangunan.</p>
            </div>
        </div>
        <div class="mb-5 overflow-hidden shadow-sm card rounded-4">
            <div class="p-0 card-body map-wrapper">
                <div id="map" class="rounded-4"></div>
                <div id="mapOffCanvas" class="map-offcanvas">
                    <div class="offcanvas-header-custom">
                        <span class="badge bg-primary-subtle text-primary px-3 rounded-pill">Data Lokasi</span>
                        <button type="button" class="btn-close" onclick="closeOffCanvas()"></button>
                    </div>
                    <div id="offCanvasContent"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/leaflet.markercluster-src.js') }}"></script>
    <script>
        // 1. Definisikan Base URL dengan Placeholder ':id'
        const detailBaseUrl = "{{ route('detail_knmp.index', ['id' => ':id']) }}";
        const locations = @json($result);

        const map = L.map('map').setView([-2.5, 118], 5);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(map);

        const markers = L.markerClusterGroup();
        const customIcon = L.icon({
            iconUrl: '/image/indonesia.svg',
            iconSize: [30, 54],
            iconAnchor: [15, 54],
        });

        locations.forEach((item) => {
            if (item.latitude && item.longitude) {
                const marker = L.marker([item.latitude, item.longitude], {
                    icon: customIcon
                });
                marker.on('click', () => openCanvas(item));
                markers.addLayer(marker);
            }
        });
        map.addLayer(markers);

        function openCanvas(data) {
            const panel = document.getElementById("mapOffCanvas");
            const content = document.getElementById("offCanvasContent");

            const finalUrl = detailBaseUrl.replace(':id', data.id);

            content.innerHTML = `
                <div class="position-relative mb-4">
                    <img src="/image/knmp.jpeg" class="w-100 rounded-4 shadow-sm" style="height: 160px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 p-3 w-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.8)); border-radius: 0 0 16px 16px;">
                        <h6 class="text-white fw-bold mb-0">${data.lokasi || 'Nama Lokasi'}</h6>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                    <div><span class="info-label">Provinsi</span><span class="info-value">${data.provinsi}</span></div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-building"></i></div>
                    <div><span class="info-label">Kabupaten / Kota</span><span class="info-value">${data.kota}</span></div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-clipboard-data"></i></div>
                    <div><span class="info-label">Tahapan</span><span class="info-value">Tahap ${data.tahapan} - ${data.tahun}</span></div>
                </div>

                <div class="mt-4 pt-2">
                    <a href="${finalUrl}" class="btn-submit text-decoration-none d-block text-center py-2">
                        Buka Detail Pembangunan <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            `;
            panel.classList.add("show");
        }

        function closeOffCanvas() {
            document.getElementById("mapOffCanvas").classList.remove("show");
        }
    </script>
@endpush
