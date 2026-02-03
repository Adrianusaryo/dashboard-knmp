@extends('layouts.app')
@section('title', 'Kontrak Lokasi - Dashboard Pengawasan KNMP')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold text-dark mb-1">Kontrak {{ $nomorKontrak }}</h6>
                <p class="text-muted tagline mb-0">Manajemen Distribusi Lokasi Pelaksanaan dan Rincian Penugasan Kontrak.</p>
            </div>
            <a class="btn-add-master shadow-sm" href="{{ route('kontrak_lokasi.create', ['contract_id' => encrypt($id)]) }}">
                <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Lokasi Pekerjaan</th>
                        <th>Nilai Kontrak</th>
                        <th width="160" class="text-center">Adendum</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($location as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($location->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">{{ $data->desa }}, Kec. {{ $data->kecamatan }}</span>
                                <span class="work-description">{{ $data->kota }}, {{ $data->provinsi }}</span>
                            </td>
                            <td>
                                <span class="work-name">
                                    Rp {{ number_format($data->nilai_kontrak, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a class="btn-detail shadow-sm px-3"
                                    href="{{ route('adendum.index', ['locations_id' => encrypt($data->id)]) }}">
                                    <i class="bi bi-file-earmark-plus me-1"></i>
                                    Adendum
                                </a>
                            </td>
                            <td>
                                <div class="action-group justify-content-center">
                                    <a href="{{ route('kontrak_lokasi.view', ['location_id' => encrypt($data->id)]) }}"
                                        class="btn-table-action" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('kontrak_lokasi.edit', ['location_id' => encrypt($data->id), 'contract_id' => encrypt($id)]) }}"
                                        class="btn-table-action btn-edit" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="javascript:void(0)" class="btn-table-action btn-delete" title="Hapus"
                                        onclick="remove('{{ encrypt($data->id) }}','{{ $data->desa }}')">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted tagline">
                Menampilkan <strong>{{ $location->firstItem() }}</strong> sampai
                <strong>{{ $location->lastItem() }}</strong> dari
                <strong>{{ $location->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $location->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const remove = async (encrypt_id, desa, kota, provinsi) => {

            const response = await Swal.fire({
                title: `Hapus Lokasi ${desa} ?`,
                text: 'Penghapusan ini bersifat permanen. Pastikan data yang dipilih sudah benar.',
                icon: "warning",
                showCancelButton: true,
                width: 'auto',
                confirmButtonColor: '#2c3e50',
                cancelButtonColor: '#ef4444',
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal",
                preConfirm: async () => {
                    try {
                        return await axios.delete(`/dashboard-pengawasan/kontrak-lokasi/${encrypt_id}`);
                    } catch (error) {
                        Swal.showValidationMessage(
                            `Gagal: ${error.response?.data?.message || 'Terjadi kesalahan sistem'}`
                        );
                    }
                }
            });

            if (response.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data lokasi telah dihapus.',
                    confirmButtonColor: '#2c3e50',
                    timer: 2000
                }).then(() => location.reload());
            }
        }
    </script>
@endpush
