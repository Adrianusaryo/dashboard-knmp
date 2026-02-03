@extends('layouts.app')
@section('title', 'Kontrak Lokasi - Dashboard Pengawasan KNMP')
@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold text-dark mb-1">Kontrak Lokasi</h6>
                <p class="text-muted tagline mb-0">Lokasi Pelaksanaan dan Rincian Penugasan Kontrak.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Lokasi Pekerjaan</th>
                        <th class="text-center">Status Adendum</th>
                        <th class="text-center">Nilai Kontrak</th>
                        <th width="160" class="text-center">Realisasi</th>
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
                            <td class="text-center">
                                <span class="badge-status {{ $data->is_adendum ? 'is-adendum' : 'no-adendum' }}">
                                    <i
                                        class="bi {{ $data->is_adendum ? 'bi-file-earmark-check-fill' : 'bi-file-earmark-excel-fill' }} me-1"></i>
                                    {{ $data->is_adendum ? 'Sudah Adenum' : 'Belum Adendum' }}
                                </span>
                            </td>
                            <td>
                                <span class="work-name text-center">
                                    Rp {{ number_format($data->display_kontrak, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a class="btn-detail shadow-sm px-3"
                                    href="{{ route('realisasi.index_realisasi', ['locations_id' => encrypt($data->id)]) }}">
                                    <i class="bi bi-file-earmark-plus me-1"></i>
                                    Realisasi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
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
