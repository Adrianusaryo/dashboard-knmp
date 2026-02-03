@extends('layouts.app')
@section('title', 'Input Progress Realisasi - Dashboard Pengawasan KNMP')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4.15.0/dist/jspreadsheet.min.css" />
    <style>
        .table-responsive-jss {
            width: 100%;
            overflow-x: auto;
            border: none;
            padding: 10px 15px;
        }

        .jss_object {
            overflow: visible !important;
        }

        #table-section {
            display: none;
            margin: 20px 0px;
        }

        .jexcel>thead>tr>td,
        .jexcel>tbody>tr>td:first-child,
        .jexcel>thead>tr>td.selected,
        .jexcel>tbody>tr.selected>td:first-child {
            background-color: #2c3e50;
            color: white;
            font-weight: 400;
            font-size: 12px
        }

        .jdropdown-description {
            font-size: 12px
        }

        .jdropdown-default .jdropdown-item:hover,
        .jdropdown-default .jdropdown-selected {
            background-color: #2c3e50;
            color: white;
            font-size: 12px
        }

        .jexcel>tbody>tr>td.readonly {
            color: #2f3f49;
            font-weight: 300;
        }

        .jexcel>tbody>tr>td {
            font-size: 12px
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="master-wrapper card p-4 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="fw-bold mb-1">Manajemen Lokasi {{ $location->name }}</h6>
                    <p class="text-muted tagline mb-0">
                        Monitoring realisasi proyek <strong>Minggu ke-{{ $mingguTerpilih }}</strong>.
                        Pastikan data realisasi sudah sesuai.
                    </p>
                </div>
                <button onclick="saveData()" class="btn-submit">
                    <i class="bi bi-save me-2"></i> Simpan Data
                </button>
            </div>

            <div class="table-responsive-jss">
                <div id="spreadsheet"></div>
            </div>
            <hr>
            <div class="row g-3 py-2">
                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center justify-content-center border-end pe-3">
                        <span class="text-uppercase fw-semibold text-muted"
                            style="font-size: 0.7rem; letter-spacing: 1px;">Total Rencana</span>
                        <div class="d-flex align-items-baseline">
                            <span id="labelTotalRencana" class="h4 fw-light text-dark mb-0">0.000</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center justify-content-center border-end pe-3">
                        <span class="text-uppercase fw-semibold text-muted"
                            style="font-size: 0.7rem; letter-spacing: 1px;">Total Realisasi</span>
                        <div class="d-flex align-items-baseline">
                            <span id="labelTotalRealisasi" class="h4 fw-light text-dark mb-0">0.000</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="d-flex flex-column align-items-center justify-content-center ps-2">
                        <span class="text-uppercase fw-semibold text-muted"
                            style="font-size: 0.7rem; letter-spacing: 1px;">Deviasi</span>
                        <div class="d-flex align-items-baseline">
                            <span id="labelDeviasi" class="h4 fw-medium text-dark mb-0">0.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4.15.0/dist/index.min.js"></script>

    <script>
        let table = null;
        const worksData = @json($works);
        const mingguIni = {{ $mingguTerpilih }};
        const mingguLalu = mingguIni - 1;

        const initialData = worksData.map(work => {
            const master = work.master_work || work.masterWork;
            const namaPekerjaan = master ? master.nama_pekerjaan : 'Nama Tidak Ditemukan';
            const wpList = work.week_plans || work.weekPlans || [];

            const planLalu = wpList.find(wp => wp.minggu == mingguLalu);
            const realLaluData = planLalu ? (planLalu.realisation || []) : [];
            const realLaluValue = realLaluData.length > 0 ? realLaluData[0].nilai_realisasi : 0;

            const planIni = wpList.find(wp => wp.minggu == mingguIni);
            const realIniData = planIni ? (planIni.realisation || []) : [];
            const realIniValue = realIniData.length > 0 ? realIniData[0].nilai_realisasi : 0;

            return [
                namaPekerjaan, // Index 0
                parseFloat(work.nilai_pekerjaan) || 0, // Index 1
                parseFloat(work.bobot) || 0, // Index 2
                planLalu ? parseFloat(planLalu.nilai_rencana) : 0, // Index 3
                parseFloat(realLaluValue), // Index 4
                planIni ? parseFloat(planIni.nilai_rencana) : 0, // Index 5
                parseFloat(realIniValue), // Index 6
                planIni ? planIni.id : null, // Index 7 (WP_ID)
                {{ $location->id }} // Index 8 (LOC_ID)
            ];
        });

        table = jspreadsheet(document.getElementById('spreadsheet'), {
            data: initialData,
            nestedHeaders: [
                [{
                        title: "Informasi Pekerjaan",
                        colspan: "3"
                    },
                    {
                        title: mingguLalu > 0 ? "Minggu " + mingguLalu + " (Lalu)" : "Minggu Lalu",
                        colspan: "2"
                    },
                    {
                        title: "Minggu " + mingguIni + " (Sekarang)",
                        colspan: "2" // Diubah dari 3 ke 2 karena foto dihapus
                    },
                ],
            ],
            columns: [{
                    title: "Uraian Pekerjaan",
                    width: 350,
                    readOnly: true
                },
                {
                    title: "Nilai (Rp)",
                    width: 160,
                    type: "numeric",
                    mask: "#.##0",
                    readOnly: true
                },
                {
                    title: "Bobot (%)",
                    width: 90,
                    readOnly: true,
                    decimal: 3
                },
                {
                    title: "Rencana",
                    width: 80,
                    readOnly: true,
                    decimal: 3
                },
                {
                    title: "Realisasi",
                    width: 80,
                    readOnly: true,
                    decimal: 3
                },
                {
                    title: "Rencana",
                    width: 80,
                    readOnly: true,
                    decimal: 3
                },
                {
                    title: "Realisasi",
                    width: 80,
                    type: "numeric",
                    decimal: 3
                },
                {
                    title: "WP_ID",
                    type: 'hidden'
                }, // Index 7
                {
                    title: "LOC_ID",
                    type: 'hidden'
                } // Index 8
            ],
            onchange: function() {
                calculateTotals();
            },
            onload: function() {
                calculateTotals();
            }
        });

        function calculateTotals() {
            if (!table) return;

            const data = table.getData();
            let totalRencana = 0;
            let totalRealisasi = 0;

            data.forEach(row => {
                // row[7] adalah WP_ID. Pastikan indeks ini benar.
                if (row[7]) {
                    // Ambil Rencana (Index 5) dan Realisasi (Index 6)
                    let rencana = String(row[5]).replace(',', '.');
                    let realisasi = String(row[6]).replace(',', '.');

                    totalRencana += parseFloat(rencana) || 0;
                    totalRealisasi += parseFloat(realisasi) || 0;
                }
            });

            const deviasi = totalRealisasi - totalRencana;

            const elRencana = document.getElementById("labelTotalRencana");
            const elRealisasi = document.getElementById("labelTotalRealisasi");
            const elDeviasi = document.getElementById("labelDeviasi");

            if (elRencana) elRencana.innerText = totalRencana.toFixed(3);
            if (elRealisasi) elRealisasi.innerText = totalRealisasi.toFixed(3);

            if (elDeviasi) {
                elDeviasi.innerText = (deviasi > 0 ? "+" : "") + deviasi.toFixed(3);

                // Memberi warna otomatis pada angka deviasi
                if (deviasi < 0) elDeviasi.className = "h4 fw-medium text-danger mb-0";
                else if (deviasi > 0) elDeviasi.className = "h4 fw-medium text-success mb-0";
                else elDeviasi.className = "h4 fw-medium text-dark mb-0";
            }
        }

        const saveData = async () => {
            const spreadsheetData = table.getData();
            const payload = spreadsheetData.filter(row => row[7] !== null).map(row => {
                let nilai = String(row[6]).replace(',', '.');
                return {
                    week_plans_id: row[7],
                    locations_id: row[8],
                    nilai_realisasi: parseFloat(nilai) || 0
                };
            });

            if (payload.length === 0) {
                Swal.fire('Peringatan', 'Tidak ada data yang valid untuk disimpan.', 'warning');
                return;
            }

            Swal.fire({
                title: 'Simpan Realisasi?',
                text: "Pastikan data realisasi yang Anda masukkan sudah benar.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2c3e50',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Simpan!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        Swal.showLoading();
                        const response = await axios.post("{{ route('realisasi.store') }}", {
                            items: payload
                        });

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = response.data.redirect_url;
                        });

                    } catch (error) {
                        const errorMsg = error.response?.data?.message || 'Terjadi kesalahan sistem.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: errorMsg
                        });
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(calculateTotals, 500);
        });
    </script>
@endpush
