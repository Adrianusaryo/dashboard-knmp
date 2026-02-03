@extends('layouts.app')
@section('title', 'Edit Lokasi - Dashboard Pengawasan KNMP')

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

        .table-responsive-jss::-webkit-scrollbar {
            height: 6px;
        }

        .jss_object {
            overflow: visible !important;
        }

        #table-section {
            margin: 20px 0px;
        }

        .jexcel>thead>tr>td,
        .jexcel>tbody>tr>td:first-child,
        .jexcel>thead>tr>td.selected,
        .jexcel>tbody>tr.selected>td:first-child {
            background-color: #2c3e50;
            color: white;
            font-weight: 400;
            font-size: 12px;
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

        .jexcel>tbody>tr>td {
            font-size: 12px
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="master-wrapper card p-4 shadow-sm border-0">
            <h6 class="fw-bold mb-1">Edit Manajemen Lokasi</h6>
            <p class="text-muted tagline mb-4">Perbarui integrasi lokasi kerja dan uraian tugas yang sudah ada.</p>

            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- Informasi Lokasi --}}
                    <div class="col-md-6 pe-md-4 border-end">
                        <h6 class="fw-bold text-capitalize text-primary mb-3 tagline">Informasi Lokasi</h6>
                        @php $fields = ['provinsi', 'kota', 'kecamatan', 'desa']; @endphp
                        @foreach ($fields as $field)
                            <div class="row mb-4 align-items-center">
                                <label
                                    class="col-sm-4 fw-medium tagline text-muted text-capitalize">{{ $field }}</label>
                                <div class="col-sm-8">
                                    <input type="text" id="{{ $field }}" class="form-control"
                                        value="{{ $location->$field }}" autocomplete="off">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Informasi Kontrak --}}
                    <div class="col-md-6 ps-md-4">
                        <h6 class="fw-bold text-capitalize text-primary mb-3 tagline">Informasi Kontrak</h6>
                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Nilai Kontrak</label>
                            <input type="text" id="nilai_kontrak" class="form-control"
                                value="{{ number_format($location->nilai_kontrak, 0, ',', '.') }}">
                        </div>
                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Durasi (Minggu)</label>
                            <input type="number" id="input_minggu" class="form-control"
                                value="{{ $location->total_minggu }}">
                        </div>
                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Latitude</label>
                            <input type="text" id="latitude" class="form-control" value="{{ $location->latitude }}">
                        </div>
                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Longitude</label>
                            <input type="text" id="longitude" class="form-control" value="{{ $location->longitude }}">
                        </div>

                        <input type="hidden" id="location_id" value="{{ $location->id }}">
                        <input type="date" hidden id="tanggal_mulai" value="{{ $location->contract->tanggal_spmk }}">
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn btn-primary w-100 btn-submit fw-bold shadow-sm" onclick="createTable()">
                            <i class="bi bi-arrow-repeat me-2"></i> Refresh Tabel Rencana Kerja
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Tabel Spreadsheet --}}
        <div id="table-section">
            <div class="master-wrapper card p-4 shadow-sm border-0 mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">Update Alokasi Rencana Mingguan</h6>
                        <p class="text-muted tagline mb-0">Distribusi nilai pekerjaan berdasarkan periode kontrak.</p>
                    </div>
                    <button id="btnSimpan" class="btn-submit" onclick="saveData()">
                        <i class="bi bi-floppy me-2"></i>Perbarui Data
                    </button>
                </div>
                <div class="table-responsive-jss">
                    <div id="rencanaGrid"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4.15.0/dist/index.min.js"></script>

    <script>
        // Masking Nilai Kontrak
        const nilaiKontrakInput = document.getElementById('nilai_kontrak');
        nilaiKontrakInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value ? new Intl.NumberFormat('id-Id').format(value) : '';
        });
        let jsSheet = null;
        const formatTanggal = (date) => {
            const bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
            return date.getDate() + " " + bulan[date.getMonth()];
        };

        const listPekerjaan = @json($data).map(item => ({
            id: item.id,
            name: item.nama_pekerjaan
        }));
        const existingData = @json($existingData);

        document.addEventListener('DOMContentLoaded', function() {
            createTable();
        });

        const createTable = () => {
            const nilaiKontrak = parseFloat(document.getElementById('nilai_kontrak').value);
            const jumlahMinggu = parseInt(document.getElementById('input_minggu').value);
            const tanggalMulaiStr = document.getElementById('tanggal_mulai').value;

            if (!nilaiKontrak || !jumlahMinggu) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Diperlukan',
                    text: 'Mohon lengkapi Nilai Kontrak dan Durasi Kontrak (Minggu) sebelum melanjutkan.',
                    confirmButtonColor: '#2c3e50',
                    confirmButtonText: 'Tutup',
                    width: 'auto',
                    padding: '1rem',
                    timer: 3000,
                    timerProgressBar: true
                });
                return;
            }


            if (jsSheet) jspreadsheet.destroy(document.getElementById('rencanaGrid'));

            let columns = [{
                    title: "Uraian Pekerjaan",
                    width: 300,
                    type: 'dropdown',
                    source: listPekerjaan,
                    autocomplete: true
                },
                {
                    title: "Nilai Pekerjaan (Rp)",
                    width: 150,
                    type: 'numeric',
                    mask: '#.##0',
                    decimal: ','
                },
                {
                    title: "Bobot (%)",
                    width: 100,
                    type: 'numeric',
                },
            ];

            let startDate = new Date(tanggalMulaiStr);
            for (let i = 0; i < jumlahMinggu; i++) {
                let mStart = new Date(startDate);
                mStart.setDate(startDate.getDate() + (i * 7));
                let mEnd = new Date(mStart);
                mEnd.setDate(mStart.getDate() + 6);
                columns.push({
                    title: `M${i+1} (${formatTanggal(mStart)}-${formatTanggal(mEnd)})`,
                    width: 120,
                    type: 'numeric',
                });
            }

            jsSheet = jspreadsheet(document.getElementById("rencanaGrid"), {
                data: existingData.length > 0 ? existingData : [
                    []
                ],
                columns: columns,
                minSpareRows: 1,
                onchange: function(instance, cell, x, y, value) {
                    if (x == 1) {
                        const nilaiKontrakMurni = document.getElementById('nilai_kontrak').value.replace(
                            /\./g, '');
                        const nilaiKontrak = parseFloat(nilaiKontrakMurni);

                        let nilaiPekerjaanMurni = value.toString().replace(/\./g, '');
                        const nilaiPekerjaan = parseFloat(nilaiPekerjaanMurni);

                        if (nilaiKontrak > 0 && !isNaN(nilaiPekerjaan)) {
                            const hitungBobot = (nilaiPekerjaan / nilaiKontrak) * 100;

                            let bobot = Number(hitungBobot.toFixed(2));

                            instance.jexcel.setValueFromCoords(2, y, bobot, true);
                        }
                    }
                }
            });
        };

        const saveData = async () => {
            const dataTabel = jsSheet.getData();

            // 1. Perbaikan Filter: Pastikan hanya baris yang ada pilihan pekerjaannya yang diambil
            const filteredData = dataTabel.filter(row => row[0] && row[0] !== "");

            if (filteredData.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tabel Kosong',
                    text: 'Mohon isi minimal satu rincian pekerjaan.',
                    confirmButtonColor: '#2c3e50',
                });
                return;
            }

            const payload = {
                location_id: document.getElementById('location_id').value,
                nilai_kontrak: parseFloat(document.getElementById('nilai_kontrak').value.replace(/\./g, '')),
                total_minggu: parseInt(document.getElementById('input_minggu').value),
                provinsi: document.getElementById('provinsi').value,
                kota: document.getElementById('kota').value,
                desa: document.getElementById('desa').value,
                kecamatan: document.getElementById('kecamatan').value,
                latitude: document.getElementById('latitude').value,
                longitude: document.getElementById('longitude').value,

                data: filteredData.map((row, index) => {
                    // Mapping Rencana Mingguan (M1, M2...)
                    const rencanaMinggu = row.slice(3).map(v => {
                        if (!v) return 0;
                        return parseFloat(v.toString().replace(/\./g, '').replace(',', '.')) ||
                            0;
                    });

                    // Ambil Nilai Pekerjaan & Bobot dengan aman
                    let rawNilai = row[1] ? row[1].toString().replace(/\./g, '').replace(',', '.') :
                        '0';
                    let rawBobot = row[2] ? row[2].toString().replace(',', '.') : '0';

                    return {
                        baris: index + 1,
                        master_works_id: row[0],
                        nilai_pekerjaan: parseFloat(rawNilai) || 0,
                        bobot: parseFloat(rawBobot) || 0,
                        rencana_mingguan: rencanaMinggu // Pastikan key ini sama dengan di Controller
                    }
                })
            }
            console.log(payload);

            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerText = "Memperbarui...";

            try {
                const response = await axios.put(
                    "{{ route('kontrak_lokasi.update', ['location_id' => $location->id, 'contract_id' => $id_contract]) }}",
                    payload
                );

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.data.message,
                    confirmButtonColor: '#2c3e50',
                }).then(() => {
                    window.location.href = response.data.redirect_url;
                });
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Simpan',
                    text: error.response?.data?.message || 'Terjadi kesalahan sistem.'
                });
            } finally {
                btn.disabled = false;
                btn.innerText = "Perbarui Data";
            }
        }
    </script>
@endpush
