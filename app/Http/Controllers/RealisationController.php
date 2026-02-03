<?php

namespace App\Http\Controllers;

use App\Models\Adendum;
use App\Models\ContractLocation;
use App\Models\Realitation;
use App\Models\WeekPlans;
use App\Models\Works;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RealisationController extends Controller
{
    public function index()
    {
        $location = ContractLocation::with(['adendums'])->paginate(10);

        // Transformasi data untuk mengecek adendum
        $location->getCollection()->transform(function ($loc) {
            $latestAdendum = $loc->adendums->sortByDesc('created_at')->first();

            if ($latestAdendum) {
                $loc->status_label = 'Adendum';
                $loc->display_kontrak = $latestAdendum->nilai_kontrak_adendum;
                $loc->is_adendum = true;
            } else {
                $loc->status_label = 'Kontrak Awal';
                $loc->display_kontrak = $loc->nilai_kontrak;
                $loc->is_adendum = false;
            }

            return $loc;
        });

        return view('pages.realisasi.realisasi', compact('location'));
    }

    public function index_realisasi($locations_id)
    {
        $id = decrypt($locations_id);
        $location = ContractLocation::findOrFail($id);

        $adendum = Adendum::where('locations_id', $id)->latest()->first();

        $totalMinggu = $adendum ? $adendum->total_minggu : $location->total_minggu;

        $works = Works::where('locations_id', $id)->when(
            $adendum,
            fn ($query) => $query->where('adendums_id', $adendum->id),
            fn ($query) => $query->whereNull('adendums_id')
        )->with('weekPlans')->get();

        $dataMinggu = collect(range(1, $totalMinggu))->map(fn ($i) => (object) [
            'nomor' => $i,
            'is_filled' => $works->flatMap->weekPlans->where('minggu', $i)->contains('is_filled', true),
        ]);

        return view('pages.realisasi.table_realisasi', compact('location', 'adendum', 'works', 'dataMinggu'));
    }

    public function create(Request $request)
    {
        $id = decrypt($request->location_id);
        $mingguTerpilih = $request->minggu;

        $location = ContractLocation::findOrFail($id);

        // Ambil adendum terakhir (kalau ada)
        $latestAdendum = Adendum::where('locations_id', $id)
            ->latest()
            ->first();

        // Ambil SEMUA works (normal + semua adendum)
        $allWorks = Works::where('locations_id', $id)
            ->with([
                'masterWork',
                'weekPlans' => function ($q) use ($mingguTerpilih) {
                    $q->whereIn('minggu', [$mingguTerpilih, $mingguTerpilih - 1]);
                },
                'weekPlans.realisation',
            ])
            ->get();

        // Pilih 1 works per master_works_id:
        // PRIORITAS:
        // 1. Yang adendumnya == latestAdendum
        // 2. Kalau tidak ada, pakai yang adendums_id == null
        $works = $allWorks
            ->groupBy('master_works_id')
            ->map(function ($items) use ($latestAdendum) {

                // Kalau ada adendum terbaru, cari yang cocok
                if ($latestAdendum) {
                    $adendumWork = $items->firstWhere('adendums_id', $latestAdendum->id);
                    if ($adendumWork) {
                        return $adendumWork;
                    }
                }

                // Kalau tidak ada, pakai yang normal (tanpa adendum)
                return $items->firstWhere('adendums_id', null)
                    ?? $items->first(); // fallback safety
            })
            ->values();

        return view('pages.realisasi.input_realisasi_table', compact('location', 'works', 'mingguTerpilih', 'latestAdendum'));
    }

    public function store(Request $request)
    {

        if (! $request->has('items') || empty($request->items)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data.'], 400);
        }

        try {
            DB::beginTransaction();

            foreach ($request->items as $item) {
                if (! $item['week_plans_id']) {
                    continue;
                }

                // 1. Simpan atau Update Data Realisasi
                Realitation::updateOrCreate(
                    ['week_plans_id' => $item['week_plans_id']],
                    [
                        'locations_id' => $item['locations_id'],
                        'nilai_realisasi' => $item['nilai_realisasi'] ?? 0,
                    ]
                );

                // 2. Update Status is_filled di tabel week_plans
                WeekPlans::where('id', $item['week_plans_id'])->update([
                    'is_filled' => true,
                ]);
            }

            DB::commit();
            $locations_id = $request->items[0]['locations_id'];

            return response()->json(['message' => 'Data Baru Berhasil Dibuat!', 'redirect_url' => route('realisasi.index_realisasi', ['locations_id' => encrypt($locations_id)])], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }
}
