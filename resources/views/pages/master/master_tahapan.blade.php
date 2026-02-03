@extends('layouts.app')
@section('title', 'Master Tahapan - Dahsboard Pengawasan KNMP')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold text-dark mb-1">Master Tahapan</h6>
                <p class="text-muted tagline mb-0">Manajamen struktur tahapan pekerjaan dan pemetaan periode tahun pekerjaan.
                </p>
            </div>
            <button class="btn-add-master shadow-sm" onclick="openModal()">
                <i class="bi bi-plus-lg me-1"></i> Tambah Data
            </button>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Tahapan & Tahun Pekerjaan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataTahapan as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($dataTahapan->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">
                                    Tahun {{ $data->tahun }} KNMP {{ $data->nama_tahap }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="javascript:void(0)" class="btn-table-action btn-edit"
                                        onclick="openModal('{{ encrypt($data->id) }}', '{{ $data->nama_tahap }}', '{{ $data->tahun }}')">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-table-action btn-delete" title="Hapus"
                                        onclick="remove('{{ encrypt($data->id) }}','{{ $data->nama_tahap }}','{{ $data->tahun }}')"><i
                                            class="bi bi-trash3"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $dataMaster->firstItem() }}</strong> sampai
                <strong>{{ $dataMaster->lastItem() }}</strong> dari
                <strong>{{ $dataMaster->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $dataMaster->links('pagination::bootstrap-4') }}
            </div>
        </div> --}}
    </div>

    <div class="modal fade" id="modalMasterTahapan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg custom-modal">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="icon-box me-1">
                            <i class="bi bi-plus-circle-fill" id="modalIcon"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-semibold text-dark mb-0" id="modalTitle">Tambah Master Tahapan</h5>
                            <p class="text-muted tagline" id="modalSubTitle">Tambahkan referensi pekerjaan baru ke
                                sistem
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="formTahapanKNMP" action="{{ route('master_period.cu') }}" method="POST">
                    @csrf
                    <input type="hidden" id="id_master" name="id_master">

                    <div class="modal-body px-4 pt-2">
                        <div class="form-group-custom mb-2">
                            <label for="nama_tahap" class="form-label-custom">Nama Tahap</label>
                            <div class="input-group-modern">
                                <i class="bi bi-layers"></i>
                                <input type="text" class="form-control" id="nama_tahap" name="nama_tahap"
                                    placeholder="Contoh: Tahap 1" required autocomplete="off">
                            </div>
                        </div>

                        <div class="form-group-custom mb-2">
                            <label for="tahun" class="form-label-custom">Tahun</label>
                            <div class="input-group-modern">
                                <i class="bi bi-calendar-check"></i>
                                <input type="number" class="form-control" id="tahun" name="tahun" min="2020"
                                    max="2099" value="{{ date('Y') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pb-4 pt-2">
                        <button type="submit" class="btn btn-save-custom">
                            <span id="btnSubmitText">Simpan Perubahan</span>
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const remove = async (encrypt_id, nama_tahap, tahun) => {
            const response = await Swal.fire({
                title: `Hapus "${nama_tahap} KNMP Tahun ${tahun}"`,
                text: 'Penghapusan ini bersifat permanen. Pastikan data yang dipilih sudah benar.',
                icon: "warning",
                width: 'auto',
                showCancelButton: true,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2c3e50',
                cancelButtonColor: '#ef4444',
                confirmButtonText: "Hapus!",
                preConfirm: async () => {
                    try {
                        return await axios.delete(`/dashboard-pengawasan/master-tahapan/${encrypt_id}`);
                    } catch (error) {
                        Swal.showValidationMessage(
                            `Gagal: ${error.response?.data?.message || 'Error'}`);
                    }
                }
            })
            if (response.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Hapus Pekerjaan',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#2c3e50',
                    confirmButtonText: 'Tutup',
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => location.reload());
            }
        }

        const openModal = (id = null, nama = '', tahun_knmp = '') => {
            const form = document.getElementById('formTahapanKNMP');
            const modalTitle = document.getElementById('modalTitle');
            const modalSubTitle = document.getElementById('modalSubTitle');
            const btnText = document.getElementById('btnSubmitText');

            if (!id) {
                modalTitle.innerText = "Tambah Tahapan KNMP";
                modalSubTitle.innerText = "Tambahkan referensi pekerjaan baru ke sistem";
                btnText.innerText = "Tambah Tahapan";
                form.reset();
                document.getElementById('id_master').value = ''
            } else {
                modalTitle.innerText = "Edit Tahapan KNMP";
                modalSubTitle.innerText = "Ubah detail referensi pekerjaan.";
                btnText.innerText = "Simpan Perubahan";
                document.getElementById('id_master').value = id;
                document.getElementById('nama_tahap').value = nama;
                document.getElementById('tahun').value = tahun_knmp;
            }

            let myModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMasterTahapan'));
            myModal.show();
        }
    </script>
@endpush
