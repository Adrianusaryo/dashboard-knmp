@extends('layouts.app')
@section('title', 'Kontrak Utama')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-1">Kontrak Utama</h5>
                <p class="text-muted small mb-0">Daftar kontrak utama</p>
            </div>
            <button class="btn-add-master shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKontrak">
                <i class="bi bi-plus-lg me-1"></i> Tambah Data
            </button>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nomor Kontrak</th>
                        <th>Nilai Kontrak</th>
                        <th>PPK</th>
                        <th>Penyedia Konstruksi</th>
                        <th width="150" class="text-center">Kontrak Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contract as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($contract->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">{{ $data->nomor_kontrak }}</span>
                            </td>
                            <td>
                                <span class="work-name">Rp {{ number_format($data->nilai_kontrak, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="work-name">{{ $data->nama_ppk }}</span>
                            </td>
                            <td>
                                <span class="work-name">{{ $data->konstruksi }}</span>
                            </td>
                            <td>
                                <a class="btn-detail shadow-sm"
                                    href="{{ route('kontrak_lokasi.index', ['contract_id' => encrypt($data->id)]) }}">
                                    <i class="bi bi-file-lock2 me-1"></i>
                                    Lokasi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $contract->firstItem() }}</strong> sampai
                <strong>{{ $contract->lastItem() }}</strong> dari
                <strong>{{ $contract->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $contract->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    {{-- Modal Contract --}}
    <div class="modal fade" id="modalTambahKontrak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg custom-modal">
                <div class="modal-header border-0 pb-0 mx-2">
                    <div class="d-flex align-items-center">
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Tambah Kontrak</h5>
                            <p class="text-muted small mb-0">Daftarkan data kontrak baru ke dalam database sistem.</p>
                        </div>
                    </div>
                </div>

                <form id="formTambahKontrak" action="{{ route('kontrak_utama.store') }}" method="POST">
                    @csrf
                    <div class="modal-body px-4 pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="nomor_kontrak" class="form-label-custom">Nomor Kontrak</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-hash"></i>
                                        <input type="text" class="form-control" id="nomor_kontrak" name="nomor_kontrak"
                                            placeholder="001/SPK/2024" required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="nilai_kontrak" class="form-label-custom">Nilai Kontrak Total</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-currency-dollar"></i>
                                        <input type="text" class="form-control" id="nilai_kontrak" name="nilai_kontrak"
                                            placeholder="1.000.000.000.000" required autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="nama_ppk" class="form-label-custom">Nama PPK</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-person-badge"></i>
                                        <input type="text" class="form-control" id="nama_ppk" name="nama_ppk"
                                            placeholder="Nama PPK" required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="unit_kerja" class="form-label-custom">Unit Kerja</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-building"></i>
                                        <input type="text" class="form-control" id="unit_kerja" name="unit_kerja"
                                            placeholder="Unit Kerja" required autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="konstruksi" class="form-label-custom">Penyedia Konstruksi</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-truck"></i>
                                        <input type="text" class="form-control" id="konstruksi" name="konstruksi"
                                            placeholder="Penyedia Konstruksi" required autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="tanggal_kontrak" class="form-label-custom">Tanggal Kontrak</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-calendar3"></i>
                                        <input type="date" class="form-control" id="tanggal_kontrak"
                                            name="tanggal_kontrak" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="nomor_spmk" class="form-label-custom">Nomor SPMK</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <input type="text" class="form-control" id="nomor_spmk" name="nomor_spmk"
                                            placeholder="001/DJPT.0/PI.000/PPK/X/2026" required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="tanggal_spmk" class="form-label-custom">Tanggal SPMK</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-calendar-check"></i>
                                        <input type="date" class="form-control" id="tanggal_spmk" name="tanggal_spmk"
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold me-auto"
                            data-bs-dismiss="modal">Batal</button>

                        <button type="submit" id="btnSubmitText" class="btn btn-save-custom">
                            <span>Simpan Kontrak</span>
                            <i class="bi bi-check2 ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const nilaiKontrak = document.getElementById('nilai_kontrak')
        nilaiKontrak.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '')
            this.value = value ? new Intl.NumberFormat('id-Id').format(value) : ''
        })

        document.getElementById('formTambahKontrak').addEventListener('submit', function() {
            nilaiKontrak.value = nilaiKontrak.value.replace(/\./g, '')
        })

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#2c3e50',
                confirmButtonText: 'Tutup',
                timer: 2000,
                timerProgressBar: true
            })
        @endif
    </script>
@endpush
