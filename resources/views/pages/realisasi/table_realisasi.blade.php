@extends('layouts.app')
@section('title', 'Realisasi - Dashboard Pengawasan KNMP')
@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold text-dark mb-1">Realisasi Progres Mingguan</h6>
                <p class="text-muted tagline mb-0">Monitoring dan pelaporan progres realisasi pekerjaan secara periodik.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Realisasi per Minggu</th>
                        <th class="text-center">Status Realisasi</th>
                        <th width="160" class="text-center">Realisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataMinggu as $data)
                        <tr>
                            <td class="text-center text-id">{{ str_pad($data->nomor, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <span class="work-name">Progres Realisasi Minggu ke-{{ $data->nomor }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge-status {{ $data->is_filled ? 'is-filled' : 'no-filled' }}">
                                    <i
                                        class="bi {{ $data->is_filled ? 'bi-check-circle-fill ' : 'bi-x-circle-fill ' }} me-1"></i>
                                    {{ $data->is_filled ? 'Sudah Input Realisasi' : 'Belum Input Realisasi' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('realisasi.create', ['location_id' => encrypt($location->id), 'minggu' => $data->nomor]) }}"
                                    class="btn-detail shadow-sm px-3">
                                    <i class="bi bi-card-image me-1"></i>
                                    Realisasi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $location->firstItem() }}</strong> sampai
                <strong>{{ $location->lastItem() }}</strong> dari
                <strong>{{ $location->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $location->links('pagination::bootstrap-4') }}
            </div>
        </div> --}}
    </div>
@endsection
