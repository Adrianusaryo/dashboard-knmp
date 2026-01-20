@extends('layouts.app')
@section('title', 'Input Rencana Proyek')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4.15.0/dist/jspreadsheet.min.css" />
    <style>
        .jss_container {
            width: 100% !important;
        }

        .jss thead td {
            background: #4f46e5 !important;
            color: #fff !important;
            font-weight: bold;
        }

        #table-section {
            display: none;
            margin-top: 20px;
        }

        .jss_object {
            overflow: visible !important;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="card p-4 shadow-sm border-0">
            <h5 class="fw-bold mb-4">Input Rencana</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Nama Kontrak</label>
                    <input type="text" id="nama_kontrak" class="form-control" placeholder="Kontrak ">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Nilai Kontrak</label>
                    <input type="number" id="nilai_lokasi" class="form-control" step="any" placeholder="100.000.000">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Durasi (Minggu)</label>
                    <input type="number" id="input_minggu" class="form-control" placeholder="12">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-dark w-100" onclick="generateTable()">Buat Tabel</button>
                </div>
            </div>
        </div>

        <div id="table-section">
            <div class="card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold">Alokasi Rencana Mingguan</h5>
                    <button id="btnSimpan" class="btn btn-primary px-4" onclick="simpanData()">Simpan Data</button>
                </div>
                <div id="rencanaGrid"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4.15.0/dist/index.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        let jSheetRencana = null;

        const listPekerjaan = @json($data).map(item => ({
            id: item.id,
            name: item.nama_pekerjaan
        }));

        function generateTable() {
            const totalKontrak = parseFloat(document.getElementById('nilai_lokasi').value);
            const jmlMinggu = parseInt(document.getElementById('input_minggu').value);

            if (!totalKontrak || !jmlMinggu) {
                alert("Isi Nilai Kontrak dan Durasi!");
                return;
            }

            document.getElementById('table-section').style.display = 'block';

            if (jSheetRencana) {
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

            for (let i = 1; i <= jmlMinggu; i++) {
                columns.push({
                    title: "M" + i,
                    width: 50,
                    type: 'numeric'
                });
            }

            jSheetRencana = jspreadsheet(document.getElementById("rencanaGrid"), {
                data: [
                    []
                ],
                columns: columns,
                minSpareRows: 1,
                onchange: function(instance, cell, x, y, value) {
                    if (x == 1) {
                        const valKontrakStr = document.getElementById('nilai_lokasi').value;
                        const valKontrak = parseFloat(valKontrakStr);

                        let valueMurni = value.toString().replace(/\./g, '').replace(',', '.');
                        const valPekerjaan = parseFloat(valueMurni);

                        if (valKontrak > 0 && !isNaN(valPekerjaan)) {
                            const hitungBobot = (valPekerjaan / valKontrak) * 100;
                            let presisi = 2;
                            if (hitungBobot < 0.1) presisi = 4;
                            if (hitungBobot < 0.001) presisi = 6;

                            let hasilAkhir = Number(hitungBobot.toFixed(presisi));

                            jSheetRencana.setValueFromCoords(2, y, hasilAkhir);
                        }
                    }
                }
            });
        }

        async function simpanData() {
            const dataTabel = jSheetRencana.getData();
            const namaKontrak = document.getElementById('nama_kontrak').value;
            const nilaiKontrak = parseFloat(document.getElementById('nilai_lokasi').value);
            const durasiMinggu = parseInt(document.getElementById('input_minggu').value);

            if (!nilaiKontrak || !durasiMinggu) {
                alert("Nilai kontrak atau durasi belum diisi!");
                return;
            }

            const dataFiltered = dataTabel.filter(row => row[0] !== "" && row[0] !== null);

            if (dataFiltered.length === 0) {
                alert('Tabel masih kosong atau Uraian belum diisi!');
                return;
            }

            const payload = {
                nama_kontrak: namaKontrak,
                nilai_kontrak: nilaiKontrak,
                durasi_minggu: durasiMinggu,
                items: dataFiltered.map((row, index) => {
                    const arrayMingguan = row.slice(3).map(v => {
                        if (v === null || v === undefined || v === '') return 0;
                        let cleanV = v.toString().replace(',', '.');
                        return parseFloat(cleanV) || 0;
                    });

                    let cleanNilai = row[1].toString().replace(/\./g, '').replace(',', '.');
                    let cleanBobot = row[2].toString().replace(',', '.');

                    return {
                        baris_ke: index + 1,
                        master_works_id: row[0],
                        nilai: parseFloat(cleanNilai) || 0,
                        bobot: parseFloat(cleanBobot) || 0,
                        rencana_mingguan: arrayMingguan
                    };
                })
            };

            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerText = "Sedang Menyimpan...";

            try {
                const response = await axios.post("{{ route('rencana.store') }}", payload);

                alert("Berhasil: " + response.data.message);
                window.location.href = response.data.redirect_url;

            } catch (error) {
                console.error(error);

                let pesanError = "Terjadi kesalahan server";
                if (error.response && error.response.data) {
                    pesanError = error.response.data.message || pesanError;
                } else if (error.request) {
                    pesanError = "Tidak ada respon dari server (Error Koneksi)";
                }

                alert("Gagal: " + pesanError);
            } finally {
                btn.disabled = false;
                btn.innerText = "Simpan Data";
            }
        }
    </script>
@endpush
