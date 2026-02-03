<?php

namespace App\Http\Controllers;

use App\Models\Adendum;
use App\Models\MasterWork;
use App\Models\Realitation;
use App\Models\WeekPlans;
use App\Models\Works;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdendumController extends Controller
{
    public function index($locations_id)
    {
        $id = decrypt($locations_id);
        $adendum = Adendum::where('locations_id', $id)->paginate(10);

        return view('pages.adendum.adendum', compact('id', 'adendum'));
    }

    public function create($locations_id)
    {
        $id = decrypt($locations_id);
        $data = MasterWork::get();

        return view('pages.adendum.input_adendum', compact('id', 'data'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $previousAdendum = Adendum::where('locations_id', $request->contract_locations_id)
                ->latest()
                ->first();

            $adendum = Adendum::create([
                'nomor_adendum' => $request->nomor_adendum,
                'locations_id' => $request->contract_locations_id,
                'nilai_kontrak_adendum' => $request->nilai_kontrak,
                'total_minggu' => $request->total_minggu,
            ]);

            foreach ($request->data as $data) {
                $work = Works::create([
                    'locations_id' => $request->contract_locations_id,
                    'adendums_id' => $adendum->id,
                    'master_works_id' => $data['master_works_id'],
                    'nilai_pekerjaan' => $data['nilai'],
                    'bobot' => $data['bobot'],
                ]);

                foreach ($data['rencana_mingguan'] as $index => $nilai) {
                    $mingguKe = $index + 1;

                    // 2. LOGIKA PENYALINAN REALISASI
                    // Cari data rencana minggu yang sama di kontrak sebelumnya
                    $oldPlan = WeekPlans::whereHas('work', function ($q) use ($request, $previousAdendum, $data) {
                        $q->where('locations_id', $request->contract_locations_id)
                            ->where('master_works_id', $data['master_works_id'])
                            ->when($previousAdendum,
                                fn ($query) => $query->where('adendums_id', $previousAdendum->id),
                                fn ($query) => $query->whereNull('adendums_id')
                            );
                    })
                        ->where('minggu', $mingguKe)
                        ->with('realisation') // Asumsi relasi namanya realisation
                        ->first();

                    // 3. Buat WeekPlans baru
                    $newPlan = WeekPlans::create([
                        'works_id' => $work->id,
                        'minggu' => $mingguKe,
                        'nilai_rencana' => $nilai,
                        'is_filled' => $oldPlan ? $oldPlan->is_filled : false, // Salin status is_filled
                    ]);

                    // 4. Jika di rencana lama sudah ada realisasi, salin datanya
                    if ($oldPlan && $oldPlan->realisation->isNotEmpty()) {
                        foreach ($oldPlan->realisation as $oldReal) {
                            Realitation::create([
                                'week_plans_id' => $newPlan->id,
                                'locations_id' => $request->contract_locations_id,
                                'nilai_realisasi' => $oldReal->nilai_realisasi,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json(['message' => 'Adendum Baru Berhasil Dibuat!', 'redirect_url' => route('adendum.index', ['locations_id' => encrypt($request->contract_locations_id)])], 200);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['message' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
        }
    }

    public function show($adendum_id)
    {
        $id = decrypt($adendum_id);
        $adendum = Adendum::with([
            'location',
            'works.masterWork',
            'works.weekPlans' => function ($q) {
                $q->orderBy('minggu', 'asc');
            },
        ])->findOrFail($id);

        return view('pages.adendum.view_adendum', compact('adendum'));
    }
}
