@extends('layouts.app')
@section('title', 'Adendum')
@push('styles')
@endpush
@section('content')
    <div class="master-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-1">{{ $namaKontrak }}</h5>
                <p class="text-muted small mb-0">Manajemen Distribusi Lokasi Pelaksanaan dan Rincian Penugasan Kontrak.</p>
            </div>
            <a class="btn-add-master shadow-sm"
                href="{{ route('input_adendum.index', ['contract_locations_id' => encrypt($id)]) }}">
                <i class="bi bi-plus-lg me-1"></i> Tambah Adendum
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nomor Adendum</th>
                        <th>Nilai Adendum</th>
                        <th></th>
                        <th width="150" class="text-center">Adendum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($adendum as $key => $data)
                        <tr>
                            <td class="text-center text-id">
                                {{ str_pad($adendum->firstItem() + $key, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <span class="work-name">{{ $data->nomor_adendum }}</span>
                            </td>
                            <td>
                                <span class="work-name">Rp
                                    {{ number_format($data->nilai_kontrak_adendum, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="text-muted small">
                Menampilkan <strong>{{ $adendum->firstItem() }}</strong> sampai
                <strong>{{ $adendum->lastItem() }}</strong> dari
                <strong>{{ $adendum->total() }}</strong> data
            </div>
            <div class="ams-pagination">
                {{ $adendum->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
