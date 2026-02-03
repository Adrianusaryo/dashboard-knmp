@extends('layouts.app')
@section('title', 'Detail KNMP - Dashboard Pengawasan KNMP')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="fw-bold mb-1" style="color: var(--clr-primary);">Pembangunan Infrastruktur KNMP {{ $location->desa }}
            </h5>
            <p class="text-muted tagline mb-0">
                <i class="bi bi-geo-alt me-1"></i> {{ $location->desa }}, Kec. {{ $location->kecamatan }},
                {{ $location->kota }},
                {{ $location->provinsi }}
            </p>
        </div>
        <a href="{{ route('sebaran_knmp.index') }}" class="btn-table-action" title="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">

            <div class="master-wrapper shadow-sm border mb-4" style="padding: 1.5rem;">
                <p class="fw-bold text-uppercase mb-3 tagline">Detail Kontrak & Pelaksanaan</p>

                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Nomor Kontrak</label>
                        <span class="tagline text-dark fw-semibold">{{ $location->contract->nomor_kontrak }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Nilai Kontrak</label>
                        <span class="tagline text-dark fw-semibold">Rp
                            {{ number_format($location->contract->nilai_kontrak, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Tanggal Kontrak</label>
                        <span
                            class="tagline text-dark fw-semibold">{{ \Carbon\Carbon::parse($location->contract->tanggal_kontrak)->translatedFormat('d F Y') }}</span>
                    </div>

                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Nomor SPMK</label>
                        <span class="tagline text-dark fw-semibold">{{ $location->contract->nomor_spmk }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Tanggal SPMK</label>
                        <span
                            class="tagline text-dark fw-semibold">{{ \Carbon\Carbon::parse($location->contract->tanggal_spmk)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="tagline fw-medium text-muted d-block">Penyedia Konstruksi</label>
                        <span class="tagline text-dark fw-semibold">{{ $location->contract->konstruksi }}</span>
                    </div>
                </div>
            </div>

            <div class="master-wrapper content-card shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-semibold mb-0" style="color: var(--clr-primary);">Kurva S Pekerjaan Berdasarkan Rencana
                        dan Realisasi</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="tagline"><i class="bi bi-circle-fill me-1" style="color: #cbd5e1; font-size: 8px;"></i>
                            Rencana</div>
                        <div class="tagline"><i class="bi bi-circle-fill me-1"
                                style="color: var(--clr-primary); font-size: 8px;"></i> Realisasi</div>
                        <span class="fw-semibold text-primary ms-2">{{ $currentProgress }}%</span>
                    </div>
                </div>

                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                    style="height: 380px; border: 1px solid var(--brd-table);">
                    <canvas id="kurvaSChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="master-wrapper shadow-sm border mb-4" style="padding: 1.5rem;">
                <p class="tagline fw-semibold text-uppercase mb-3">Unit Kerja & PPK</p>
                <div class="mb-3">
                    <label class="tagline fw-medium text-muted d-block">Nama PPK</label>
                    <span class="tagline text-dark fw-semibold">{{ $location->contract->nama_ppk }}</span>
                </div>
                <div class="mb-0">
                    <label class="tagline fw-medium text-muted d-block">Unit Kerja</label>
                    <span class="tagline text-dark fw-semibold">{{ $location->contract->unit_kerja }}</span>
                </div>
            </div>

            <div class="master-wrapper content-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="color: var(--clr-primary);">Dokumentasi Visual</h6>
                    <i class="bi bi-camera text-muted tagline"></i>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden border bg-light">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=300&q=80"
                                class="img-fluid object-fit-cover" alt="Progres 0%">
                            <div class="position-absolute bottom-0 start-0 m-1">
                                <span class="badge bg-white text-dark border-0 tagline shadow-sm"
                                    style="font-size: 7px; opacity: 0.9;">PEKERJAAN 0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden border bg-light">
                            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19480c5?auto=format&fit=crop&w=300&q=80"
                                class="img-fluid object-fit-cover" alt="Progres 25%">
                            <div class="position-absolute bottom-0 start-0 m-1">
                                <span class="badge bg-white text-dark border-0 tagline shadow-sm"
                                    style="font-size: 7px; opacity: 0.9;">PROG. 25%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden border bg-light">
                            <img src="https://images.unsplash.com/photo-1503387762-592dee58c460?auto=format&fit=crop&w=300&q=80"
                                class="img-fluid object-fit-cover" alt="Progres 50%">
                            <div class="position-absolute bottom-0 start-0 m-1">
                                <span class="badge bg-white text-dark border-0 tagline shadow-sm"
                                    style="font-size: 7px; opacity: 0.9;">PROG. 50%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden border bg-light">
                            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=300&q=80"
                                class="img-fluid object-fit-cover" alt="Terbaru">
                            <div class="position-absolute bottom-0 start-0 m-1">
                                <span class="badge bg-white text-dark border-0 tagline shadow-sm"
                                    style="font-size: 7px; opacity: 0.9;">TERBARU</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn-detail w-100 py-2 border bg-white text-dark" style="font-size: 11px;">
                            <i class="bi bi-images me-2 text-muted"></i> Selengkapnya
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .text-primary {
            color: var(--clr-primary) !important;
        }

        .bg-light {
            background-color: var(--bg-table-head) !important;
        }
    </style>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('kurvaSChart').getContext('2d');

        // Data dari Controller
        const labels = {!! json_encode($labels) !!};
        const dataRencana = {!! json_encode($dataRencanaAkumulasi) !!};
        const dataRealisasi = {!! json_encode($dataRealisasiAkumulasi) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Realisasi (%)',
                        data: dataRealisasi,
                        borderColor: '#2c3e50', // Warna Primary Anda
                        backgroundColor: 'rgba(44, 62, 80, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#2c3e50',
                        borderWidth: 2,
                        zIndex: 2
                    },
                    {
                        label: 'Rencana (%)',
                        data: dataRencana,
                        borderColor: '#cbd5e1', // Warna Abu-abu Rencana
                        backgroundColor: 'transparent',
                        borderDash: [5, 5], // Garis Putus-putus
                        fill: false,
                        tension: 0.4,
                        pointRadius: 0,
                        borderWidth: 2,
                        zIndex: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: value => value + '%',
                            stepSize: 20,
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            color: '#f0f0f0'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endpush
