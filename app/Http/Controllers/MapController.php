<?php

namespace App\Http\Controllers;

use App\Models\ContractLocation;

class MapController extends Controller
{
    public function index()
    {
        $location = ContractLocation::with('contract.master_period')->get();
        $result = $location->map(fn ($item) => [
            'id' => $item->id,
            'lokasi' => $item->desa,
            'provinsi' => $item->provinsi,
            'kota' => $item->kota,
            'kecamatan' => $item->kecamatan,
            'latitude' => $item->latitude,
            'longitude' => $item->longitude,
            'tahapan' => $item->contract->master_period->nama_tahap ?? '1',
            'tahun' => $item->contract->master_period->tahun ?? '2025',
            'penyedia_konstruksi' => $item->contract->konstruksi,
        ]);

        return view('pages.knmp.sebaran_knmp', compact('result'));
    }

    public function index_detail_knmp($id)
    {
        $location = ContractLocation::with(['contract', 'works.weekPlans.realisation'])
            ->findOrFail($id);

        $totalMinggu = $location->total_minggu;
        $labels = [];
        $dataRencanaAkumulasi = [];
        $dataRealisasiAkumulasi = [];

        $currentAccRencana = 0;
        $currentAccRealisasi = 0;

        // Untuk melacak sampai minggu keberapa realisasi diisi
        $lastWeekWithData = 0;
        foreach ($location->works as $work) {
            foreach ($work->weekPlans as $wp) {
                if ($wp->realisation->isNotEmpty()) {
                    $lastWeekWithData = max($lastWeekWithData, $wp->minggu);
                }
            }
        }

        for ($i = 1; $i <= $totalMinggu; $i++) {
            $labels[] = 'Minggu '.$i;

            $totalMingguRencana = 0;
            $totalMingguRealisasi = 0;

            foreach ($location->works as $work) {
                // Gunakan optional atau null-safe (?->) dan pastikan nama relasi 'weekPlans'
                $wp = $work->weekPlans?->where('minggu', $i)->first();

                if ($wp) {
                    $totalMingguRencana += $wp->nilai_rencana;
                    $totalMingguRealisasi += $wp->realisation->sum('nilai_realisasi');
                }
            }

            // Akumulasi Rencana (Selalu diisi sampai total_minggu)
            $currentAccRencana += $totalMingguRencana;
            $dataRencanaAkumulasi[] = round($currentAccRencana, 2);

            // Akumulasi Realisasi (Hanya diisi sampai minggu terakhir yang ada datanya)
            if ($i <= $lastWeekWithData || $i == 1) {
                $currentAccRealisasi += $totalMingguRealisasi;
                $dataRealisasiAkumulasi[] = round($currentAccRealisasi, 2);
            }

            $currentProgress = end($dataRealisasiAkumulasi) ?: 0;
        }

        return view('pages.knmp.detail_knmp', compact(
            'location',
            'labels',
            'dataRencanaAkumulasi',
            'dataRealisasiAkumulasi',
            'currentProgress'
        ));
    }
}
