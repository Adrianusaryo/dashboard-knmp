@extends('layouts.app')
@section('title', 'Input Adendum - Dashboard Pengawasan KNMP')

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
        }

        .jexcel>tbody>tr>td {
            font-size: 12px
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="master-wrapper card p-4 shadow-sm border-0">
            <h6 class="fw-bold mb-1">Manajemen Adendum</h6>
            <p class="text-muted tagline mb-4">Dokumentasi dan Pengawasan Perubahan Ketentuan Kontrak.</p>
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="hidden" id="contract_locations_id" value="{{ $id }}">
                    <label class="form-label-custom">Nomor Adendum</label>
                    <input type="text" id="nomor_adendum" class="form-control" autocomplete="off"
                        placeholder="Nomor Adendum">
                </div>
                <div class="col-md-3">
                    <label class="form-label-custom">Nilai Kontrak</label>
                    <input type="text" id="nilai_kontrak" class="form-control" autocomplete="off"
                        placeholder="100.000.000">
                </div>
                <div class="col-md-3">
                    <label class="form-label-custom">Durasi (Minggu)</label>
                    <input type="number" id="input_minggu" class="form-control" autocomplete="off" placeholder="12">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn-submit" onclick="createTable()">
                        <i class="bi bi-table me-2"></i>Buat Tabel
                    </button>
                </div>
            </div>
        </div>

        <div id="table-section">
            <div class="master-wrapper card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">Alokasi Adendum Rencana Mingguan</h6>
                        <p class="text-muted tagline">Sinkronisasi Distribusi Bobot dan Penjadwalan Kerja Pasca
                            Penyesuaian Kontrak.</p>
                    </div>
                    <button id="btnSimpan" class="btn-submit" onclick="saveData()"><i class="bi bi-floppy me-2"></i>Simpan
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


        // Ambil data dari master pekerjaan
        const listPekerjaan = @json($data).map(item => ({
            id: item.id,
            name: item.nama_pekerjaan
        }))

        let jsSheet = null

        const createTable = () => {
            const nilaiKontrak = parseFloat(document.getElementById('nilai_kontrak').value);
            const jumlahMinggu = parseInt(document.getElementById('input_minggu').value);

            if (!nilaiKontrak || !jumlahMinggu) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Diperlukan',
                    text: 'Mohon lengkapi Nilai Kontrak dan Durasi Kontrak (Minggu) sebelum melanjutkan.',
                    confirmButtonColor: '#4f46e5',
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
                    title: "Nilai (Rp)",
                    width: 150,
                    type: 'numeric'
                },
                {
                    title: "Bobot (%)",
                    width: 100,
                    type: 'numeric'
                },
            ];

            for (let i = 1; i <= jumlahMinggu; i++) {
                columns.push({
                    title: "M" + i,
                    width: 50,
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
            const nomorAdendum = document.getElementById('nomor_adendum').value
            const nilaiKontrakMurni = parseFloat(document.getElementById('nilai_kontrak').value.replace(
                /\./g,
                ''))
            const contractLocationId = document.getElementById('contract_locations_id').value
            const jumlahMinggu = parseInt(document.getElementById('input_minggu').value)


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
                nomor_adendum: nomorAdendum,
                contract_locations_id: contractLocationId,
                nilai_kontrak: nilaiKontrakMurni,
                total_minggu: jumlahMinggu,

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
                const response = await axios.post("{{ route('input_adendum.store') }}", payload);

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
