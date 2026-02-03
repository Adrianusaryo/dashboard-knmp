@extends('layouts.app')
@section('title', 'Kontrak Utama - Dashboard Pengawasan KNMP')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold text-dark mb-1">Kontrak Utama</h6>
                <p class="text-muted tagline mb-0">Daftar kontrak utama</p>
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
                        <th class="text-center">Nomor Kontrak</th>
                        <th class="text-center">Nilai Kontrak</th>
                        <th class="text-center">PPK</th>
                        <th width="140" class=" text-center">Kontrak Lokasi</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($contract as $key => $data)
                        <tr>
                            <td class="text-id">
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
                                <a class="btn-detail shadow-sm"
                                    href="{{ route('kontrak_lokasi.index', ['contract_id' => encrypt($data->id)]) }}">
                                    <i class="bi bi-file-lock2 me-1"></i>
                                    Lokasi
                                </a>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="javascript:void(0)" class="btn-table-action btn-edit"
                                        onclick="openModal('{{ encrypt($data->id) }}', '{{ $data->nama_kegiatan }}', '{{ $data->nomor_kontrak }}','{{ $data->nilai_kontrak }}','{{ $data->konstruksi }}','{{ $data->nama_ppk }}','{{ $data->unit_kerja }}','{{ $data->tanggal_kontrak }}','{{ $data->master_periods_id }}','{{ $data->nomor_spmk }}','{{ $data->tanggal_spmk }}')">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-table-action btn-delete" title="Hapus"
                                        onclick="remove('{{ encrypt($data->id) }}','{{ $data->nomor_kontrak }}')"><i
                                            class="bi bi-trash3"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted tagline">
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
                            <h5 class="modal-title fw-bold text-dark mb-0" id="modalTitle">Tambah Kontrak</h5>
                            <p class="text-muted tagline mb-0" id="modalSubTitle">Daftarkan data kontrak baru ke dalam
                                database sistem.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="formTambahKontrak" action="{{ route('kontrak_utama.cu') }}" method="POST">
                    @csrf
                    <input type="hidden" id="id_contract" name="id_contract">
                    <div class="modal-body px-4 pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-custom mb-4">
                                    <label for="nomor_kontrak" class="form-label-custom">Nama Kegiatan </label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-tools"></i>
                                        <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan"
                                            placeholder="Pembangunan Kampung Nelayan Merah Putih " required
                                            autocomplete="off">
                                    </div>
                                </div>
                            </div>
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
                                    <label for="master_periods_id" class="form-label-custom">Tahapan KNMP</label>
                                    <div class="input-group-modern">
                                        <i class="bi bi-layers"></i> <select class="form-control form-select-custom"
                                            id="master_periods_id" name="master_periods_id" required>
                                            <option value="" selected disabled>Pilih Tahapan...</option>
                                            @foreach ($master_periods as $period)
                                                <option value="{{ $period->id }}">{{ $period->nama_tahap }} KNMP Tahun

                                                    {{ $period->tahun }}</option>
                                            @endforeach
                                        </select>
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
        const nilai_kontrak_input = document.getElementById('nilai_kontrak');

        const MaskingNilaiKontrak = (value) => {
            if (!value) return '';
            let cleanValue = value.toString().replace(/\D/g, '');
            return new Intl.NumberFormat('id-Id').format(cleanValue);
        };

        nilai_kontrak_input.addEventListener('input', function() {
            this.value = MaskingNilaiKontrak(this.value);
        });

        document.getElementById('formTambahKontrak').addEventListener('submit', function() {
            nilai_kontrak_input.value = nilai_kontrak_input.value.replace(/\./g, '');
        });

        const openModal = (id = null, kegiatan = '', no_kontrak = '', nilai = 0, konstruksi = '', ppk = '', unit = '',
            tanggal = '', period_id = '', nomor_spmk = '', tanggal_spmk = '') => {

            const form = document.getElementById('formTambahKontrak');
            const modalTitle = document.getElementById('modalTitle');
            const btnText = document.getElementById('btnSubmitText');

            if (!id) {
                modalTitle.innerText = "Tambah Kontrak";
                btnText.innerText = "Simpan Kontrak";
                form.reset();
                document.getElementById('id_contract').value = '';
            } else {
                modalTitle.innerText = "Edit Kontrak";
                btnText.innerText = "Simpan Perubahan";

                document.getElementById('id_contract').value = id;
                document.getElementById('nama_kegiatan').value = kegiatan;
                document.getElementById('nomor_kontrak').value = no_kontrak;

                document.getElementById('nilai_kontrak').value = MaskingNilaiKontrak(nilai);

                document.getElementById('konstruksi').value = konstruksi;
                document.getElementById('nama_ppk').value = ppk;
                document.getElementById('unit_kerja').value = unit;
                document.getElementById('tanggal_kontrak').value = tanggal;
                document.getElementById('master_periods_id').value = period_id;
                document.getElementById('nomor_spmk').value = nomor_spmk;
                document.getElementById('tanggal_spmk').value = tanggal_spmk;
            }

            let myModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahKontrak'));
            myModal.show();
        }

        document.getElementById('modalTambahKontrak').addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('formTambahKontrak');
            form.reset();
            document.getElementById('id_contract').value = '';
            document.getElementById('master_periods_id').value = '';
            document.getElementById('modalTitle').innerText = "Tambah Kontrak";
            document.getElementById('btnSubmitText').innerText = "Simpan Kontrak";
        });

        const remove = async (encrypt_id, nomor_kontrak) => {
            const response = await Swal.fire({
                title: `Hapus Kontrak Nomor "${nomor_kontrak}"`,
                text: 'Penghapusan ini bersifat permanen. Pastikan data yang dipilih sudah benar.',
                icon: "warning",
                showCancelButton: true,
                cancelButtonText: 'Batal',
                width: 'auto',
                confirmButtonColor: '#2c3e50',
                cancelButtonColor: '#ef4444',
                confirmButtonText: "Hapus!",
                preConfirm: async () => {
                    try {
                        return await axios.delete(
                            `/dashboard-pengawasan/kontrak-utama/${encrypt_id}`);
                    } catch (error) {
                        Swal.showValidationMessage(
                            `Gagal: ${error.response?.data?.message || 'Error'}`);
                    }
                }
            })
            if (response.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    confirmButtonColor: '#2c3e50',
                    timer: 2000
                }).then(() => location.reload());
            }
        }

        if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#2c3e50',
                timer: 2000
            });
        endif
    </script>
@endpush
