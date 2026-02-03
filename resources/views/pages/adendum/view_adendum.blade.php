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
                <div class="col-md-4">
                    {{-- <input type="hidden" id="contract_locations_id" value="{{ $id }}"> --}}
                    <label class="form-label-custom ">Nomor Adendum</label>
                    <input type="text" id="nomor_adendum" readonly class="form-control" autocomplete="off"
                        placeholder="Nomor Adendum" value="{{ $adendum->nomor_adendum }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-custom ">Nilai Kontrak</label>
                    <input type="text" id="nilai_kontrak" readonly class="form-control" autocomplete="off"
                        placeholder="100.000.000" value="{{ $adendum->nilai_kontrak_adendum }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label-custom ">Durasi (Minggu)</label>
                    <input type="number" id="input_minggu" readonly class="form-control" autocomplete="off"
                        placeholder="12" value="{{ $adendum->total_minggu }}">
                </div>
            </div>
        </div>

        <div id="table-section">
            <div class="master-wrapper card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <h6 class="fw-bold mb-1">Alokasi Adendum Rencana Mingguan</h6>
                        <p class="text-muted tagline">Sinkronisasi Distribusi Bobot dan Penjadwalan Kerja Pasca
                            Penyesuaian Kontrak.</p>
                    </div>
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
        const formatRupiah = (val) => {
            let cleanValue = val.toString().replace(/\D/g, '');
            return new Intl.NumberFormat('id-ID').format(cleanValue);
        };

        const works = @json($adendum->works);
        const jumlahMinggu = parseInt(document.getElementById('input_minggu').value);

        const initialData = works.map(work => {
            // Pemetaan row pada header tabel
            let row = [
                work.master_work?.nama_pekerjaan || 'N/A',
                parseFloat(work.nilai_pekerjaan) || 0,
                parseFloat(work.bobot) || 0
            ];
            // Looping sebanyak jumlah minggu kemudian dimasukan sebagai header tabel
            for (let i = 1; i <= jumlahMinggu; i++) {
                const plan = work.week_plans.find(p => p.minggu === i);
                row.push(plan ? parseFloat(plan.nilai_rencana) : 0);
            }
            return row;
        });

        const createTable = (data) => {
            document.getElementById('table-section').style.display = 'block';

            let columns = [{
                    title: "Uraian Pekerjaan",
                    width: 300,
                    readOnly: true
                },
                {
                    title: "Nilai (Rp)",
                    width: 150,
                    type: 'numeric',
                    mask: '#.##0',
                    readOnly: true
                },
                {
                    title: "Bobot (%)",
                    width: 100,
                    readOnly: true,
                    decimal: 3
                },
            ];

            for (let i = 1; i <= jumlahMinggu; i++) {
                columns.push({
                    title: "M" + i,
                    width: 60,
                    type: 'numeric',
                    readOnly: true,
                    decimal: 3
                });
            }

            jspreadsheet(document.getElementById("rencanaGrid"), {
                data: data,
                columns: columns,
                editable: false,
                allowInsertRow: false,
                allowDeleteRow: false,
                columnSorting: false,
            });
        };

        window.addEventListener('DOMContentLoaded', () => {
            nilaiKontrakInput.value = formatRupiah(nilaiKontrakInput.value);
            createTable(initialData);
        });
    </script>
@endpush
