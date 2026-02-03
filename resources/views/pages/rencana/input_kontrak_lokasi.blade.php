@extends('layouts.app')
@section('title', 'Input Lokasi - Dashboard Pengawasan KNMP')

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
            <h6 class="fw-bold mb-1">Manajemen Lokasi</h6>
            <p class="text-muted tagline mb-4">Integrasi lokasi kerja dan uraian tugas untuk pemetaan jadwal mingguan yang
                terukur.</p>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 pe-md-4 border-end">
                        <h6 class="fw-bold text-capitalize text-primary mb-3 tagline" style="letter-spacing: 1px;">Informasi
                            Lokasi</h6>

                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-4 fw-medium tagline text-muted">Provinsi</label>
                            <div class="col-sm-8">
                                <input type="text" id="provinsi" class="form-control" placeholder="Contoh: Jawa Barat"
                                    autocomplete="off">
                            </div>
                        </div>

                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-4 fw-medium tagline text-muted">Kota/Kabupaten</label>
                            <div class="col-sm-8">
                                <input type="text" id="kota" class="form-control" placeholder="Contoh: Bandung"
                                    autocomplete="off">
                            </div>
                        </div>

                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-4 fw-medium tagline text-muted">Kecamatan</label>
                            <div class="col-sm-8">
                                <input type="text" id="kecamatan" class="form-control" placeholder="Contoh: Cicendo"
                                    autocomplete="off">
                            </div>
                        </div>

                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-4 fw-medium tagline text-muted">Desa/Kelurahan</label>
                            <div class="col-sm-8">
                                <input type="text" id="desa" class="form-control" placeholder="Contoh: Pasirkaliki"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 ps-md-4">
                        <h6 class="fw-bold text-capitalize text-primary mb-3 tagline" style="letter-spacing: 1px;">
                            Informasi Kontrak
                        </h6>

                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Nilai Kontrak</label>
                            <input type="text" id="nilai_kontrak" class="form-control" placeholder="Contoh : 100.000.000"
                                autocomplete="off">
                        </div>

                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Durasi (Minggu)</label>
                            <input type="number" id="input_minggu" class="form-control" placeholder="Contoh : 12"
                                autocomplete="off">
                        </div>

                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Latitude</label>
                            <input type="text" id="latitude" class="form-control" placeholder="Contoh: -6.175392"
                                autocomplete="off">
                        </div>

                        <div class="mb-4 d-flex align-items-center">
                            <label class="fw-medium tagline text-muted me-3" style="width:160px;">Longitude</label>
                            <input type="text" id="longitude" class="form-control" placeholder="Contoh: 106.827153"
                                autocomplete="off">
                        </div>
                        <input type="text" hidden id="contract_id" class="form-control" value="{{ $id }}">

                        <input type="date" hidden id="tanggal_mulai" class="form-control"
                            value="{{ $contract->tanggal_spmk }}">
                    </div>


                    <div class="col-12 mt-3">
                        <button class="btn btn-dark w-100 btn-submit fw-bold shadow-sm" onclick="createTable()">
                            <i class="bi bi-table me-2"></i> Susun Rencana Kerja Mingguan
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <div id="table-section">
            <div class="master-wrapper card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">Alokasi Rencana Mingguan</h6>
                        <p class="text-muted tagline mb-0">Distribusi nilai pekerjaan berdasarkan periode kontrak.</p>
                    </div>
                    <button id="btnSimpan" class="btn-submit " onclick="saveData()"><i class="bi bi-floppy me-2"></i>Simpan
                        Data</button>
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
        const nilaiKontrak = document.getElementById('nilai_kontrak')
        nilaiKontrak.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '')
            e.target.value = value ? new Intl.NumberFormat('id-Id').format(value) : ''
        })

        const listPekerjaan = @json($data).map(item => ({
            id: item.id,
            name: item.nama_pekerjaan
        }))

        let jsSheet = null

        const bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

        const formatTanggal = (date) => {
            let d = date.getDate();
            let m = bulan[date.getMonth()];
            return d + " " + m;
        };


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

            document.getElementById('table-section').style.display = 'block';

            if (jsSheet) {
                jspreadsheet.destroy(document.getElementById('rencanaGrid'));
            }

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
                    type: 'numeric'
                },
                {
                    title: "Bobot (%)",
                    width: 100,
                    type: 'numeric'
                },
            ];

            let startDate = new Date(tanggalMulaiStr);

            for (let i = 0; i < jumlahMinggu; i++) {
                let mingguMulai = new Date(startDate);
                mingguMulai.setDate(startDate.getDate() + (i * 7));

                let mingguAkhir = new Date(mingguMulai);
                mingguAkhir.setDate(mingguMulai.getDate() + 6);

                let label = "M" + (i + 1) + " (" + formatTanggal(mingguMulai) + " - " + formatTanggal(mingguAkhir) +
                    ")";

                columns.push({
                    title: label,
                    width: 200,
                    type: 'numeric'
                });
            }


            jsSheet = jspreadsheet(document.getElementById("rencanaGrid"), {
                data: [
                    []
                ],
                columns: columns,
                minSpareRows: 1,
                onchange: function(instance, cell, x, y, value) {
                    if (x == 1) {
                        const nilaiKontrakMurni = document.getElementById('nilai_kontrak').value.replace(
                            /\./g,
                            '');
                        const nilaiKontrak = parseFloat(nilaiKontrakMurni);

                        let nilaiPekerjaanMurni = value.toString().replace(/\./g, '').replace(',', '.');
                        const nilaiPekerjaan = parseFloat(nilaiPekerjaanMurni);

                        if (nilaiKontrak > 0 && !isNaN(nilaiPekerjaan)) {
                            const hitungBobot = (nilaiPekerjaan / nilaiKontrak) * 100;

                            let bobot = Number(hitungBobot.toFixed(2));

                            jsSheet.setValueFromCoords(2, y, bobot);
                        }
                    }
                }
            });
        }

        const saveData = async () => {
            const dataTabel = jsSheet.getData()
            const nilaiKontrakMurni = parseFloat(document.getElementById('nilai_kontrak').value.replace(
                /\./g,
                ''))
            const contractId = document.getElementById('contract_id').value
            const jumlahMinggu = parseInt(document.getElementById('input_minggu').value)
            const provinsi = document.getElementById('provinsi').value
            const kota = document.getElementById('kota').value
            const desa = document.getElementById('desa').value
            const kecamatan = document.getElementById('kecamatan').value
            const latitude = document.getElementById('latitude').value
            const longitude = document.getElementById('longitude').value


            const filteredData = dataTabel.filter(row => row[0] !== '' && row[0] !== null)
            if (filteredData.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tabel Kosong',
                    text: 'Mohon isi minimal satu rincian pekerjaan pada tabel spreadsheet sebelum menyimpan.',
                    confirmButtonColor: '#2c3e50',
                    confirmButtonText: 'Tutup',
                    width: 'auto',
                    timer: 3000,
                    timerProgressBar: true
                });
                return;
            }

            const payload = {
                contract_id: contractId,
                nilai_kontrak: nilaiKontrakMurni,
                total_minggu: jumlahMinggu,
                provinsi: provinsi,
                kota: kota,
                desa: desa,
                kecamatan: kecamatan,
                latitude: latitude,
                longitude: longitude,

                data: filteredData.map((row, index) => {
                    const rencanaMinggu = row.slice(3).map(v => {
                        if (v === null || v === undefined || v === '') return 0;
                        let cleanData = v.toString().replace(',', '.');
                        return parseFloat(cleanData) || 0;
                    })

                    let rencana = row[1].toString().replace(/\./g, '').replace(',', '.')
                    let bobot = row[2].toString().replace(',', '.')
                    return {
                        baris: index + 1,
                        master_works_id: row[0],
                        nilai: parseFloat(rencana) || 0,
                        bobot: parseFloat(bobot) || 0,
                        rencana_mingguan: rencanaMinggu
                    }
                })
            }

            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerText = "Sedang Menyimpan...";

            try {
                const response = await axios.post("{{ route('kontrak_lokasi.store') }}", payload);

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.data.message,
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonColor: '#2c3e50',
                    confirmButtonText: 'Close!'
                }).then((result) => {
                    window.location.href = response.data.redirect_url;
                });

            } catch (error) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Informasi Tidak Lengkap',
                    text: 'Mohon lengkapi seluruh data pada formulir dan tabel pekerjaan sebelum melanjutkan proses penyimpanan.',
                    confirmButtonColor: '#2c3e50',
                    confirmButtonText: 'Tutup',
                    width: 'auto',
                    timer: 3000,
                    timerProgressBar: true
                });

            } finally {
                btn.disabled = false;
                btn.innerText = "Simpan Data";
            }
        }
    </script>
@endpush
