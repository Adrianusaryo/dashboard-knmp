@extends('layouts.app')
@section('title', 'Kontrak Lokasi')

@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-1">Kontrak {{ $nomorKontrak }}</h5>
                <p class="text-muted small mb-0">Manajemen Distribusi Lokasi Pelaksanaan dan Rincian Penugasan Kontrak.</p>
            </div>
            <a class="btn-add-master shadow-sm"
                href="{{ route('input_kontrak_lokasi.index', ['contract_id' => encrypt($id)]) }}">
                <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nama Kontrak</th>
                        <th>Nilai Kontrak</th>
                        <th>Provinsi</th>
                        <th>Kota</th>
                        <th>Desa</th>
                        <th width="150" class="text-center">Adendum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($location as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($location->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">{{ $data->nama_kontrak }}</span>
                            </td>
                            <td>
                                <span class="work-name">Rp {{ number_format($data->nilai_kontrak, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="work-name">{{ $data->provinsi }}</span>
                            </td>
                            <td>
                                <span class="work-name">{{ $data->kota }}</span>
                            </td>
                            <td>
                                <span class="work-name">{{ $data->desa }}</span>
                            </td>
                            <td>
                                <a class="btn-detail shadow-sm"
                                    href="{{ route('adendum.index', ['contract_locations_id' => encrypt($data->id)]) }}">
                                    <i class="bi bi-file-lock2 me-1"></i>
                                    Adendum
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
