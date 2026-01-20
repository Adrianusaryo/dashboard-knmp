@extends('layouts.app')
@section('title', 'Master Pekerjaan')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-1">Master Pekerjaan</h5>
                <p class="text-muted small mb-0">Daftar referensi uraian tugas untuk input rencana mingguan.</p>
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
                        <th>Uraian & Deskripsi Pekerjaan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataMaster as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($dataMaster->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">{{ $data->nama_pekerjaan }}</span>
                                <span class="work-description">{{ $data->deskripsi }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="javascript:void(0)" class="btn-table-action"
                                        onclick="openModal('{{ encrypt($data->id) }}', '{{ $data->nama_pekerjaan }}', '{{ $data->deskripsi }}')">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-table-action btn-del" title="Hapus"
                                        onclick="remove('{{ encrypt($data->id) }}','{{ $data->nama_pekerjaan }}')"><i
                                            class="bi bi-trash3"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $dataMaster->firstItem() }}</strong> sampai
                <strong>{{ $dataMaster->lastItem() }}</strong> dari
                <strong>{{ $dataMaster->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $dataMaster->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalMasterPekerjaan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg custom-modal">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="icon-box me-3">
                            <i class="bi bi-plus-circle-fill" id="modalIcon"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0" id="modalTitle">Tambah Master Pekerjaan</h5>
                            <p class="text-muted small mb-0" id="modalSubTitle">Tambahkan referensi pekerjaan baru ke sistem
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="formMasterPekerjaan" action="{{ route('master_pekerjaan.cu') }}" method="POST">
                    @csrf
                    <input type="hidden" id="id_master" name="id_master">

                    <div class="modal-body px-4 pt-4">
                        <div class="form-group-custom mb-4">
                            <label for="nama_pekerjaan" class="form-label-custom">Nama Pekerjaan</label>
                            <div class="input-group-modern">
                                <i class="bi bi-briefcase"></i>
                                <input type="text" class="form-control" id="nama_pekerjaan" name="nama_pekerjaan"
                                    placeholder="Contoh: Pembangunan Jembatan Beton" required autocomplete="off">
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label for="deskripsi" class="form-label-custom">Deskripsi Singkat</label>
                            <textarea class="form-control textarea-modern" id="deskripsi" name="deskripsi" rows="4"
                                placeholder="Masukkan detail pekerjaan atau ruang lingkupnya"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold me-auto"
                            data-bs-dismiss="modal">Batal</button>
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
        const remove = async (encrypt_id, nama_pekerjaan) => {
            const response = await Swal.fire({
                title: `Hapus "${nama_pekerjaan}"`,
                text: 'Penghapusan ini bersifat permanen. Pastikan data yang dipilih sudah benar.',
                icon: "warning",
                width: 'auto',
                showCancelButton: true,
                confirmButtonColor: '#2c3e50',
                cancelButtonColor: '#ef4444',
                confirmButtonText: "Ya, Hapus!",
                preConfirm: async () => {
                    try {
                        return await axios.delete(`/pengawasan/master-pekerjaan/${encrypt_id}`);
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

        const openModal = (id = null, nama = '', desk = '') => {
            const form = document.getElementById('formMasterPekerjaan');
            const modalTitle = document.getElementById('modalTitle');
            const modalSubTitle = document.getElementById('modalSubTitle');
            const btnText = document.getElementById('btnSubmitText');

            if (!id) {
                modalTitle.innerText = "Tambah Master Pekerjaan";
                modalSubTitle.innerText = "Tambahkan referensi pekerjaan baru ke sistem";
                btnText.innerText = "Tambah Pekerjaan";
                form.reset();
                document.getElementById('id_master').value = ''
            } else {
                modalTitle.innerText = "Edit Master Pekerjaan";
                modalSubTitle.innerText = "Ubah detail referensi pekerjaan.";
                btnText.innerText = "Simpan Perubahan";
                document.getElementById('id_master').value = id;
                document.getElementById('nama_pekerjaan').value = nama;
                document.getElementById('deskripsi').value = desk;
            }

            let myModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMasterPekerjaan'));
            myModal.show();
        }
    </script>
@endpush
