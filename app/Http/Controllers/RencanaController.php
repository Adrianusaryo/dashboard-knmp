<?php

namespace App\Http\Controllers;

use App\Models\Adendum;
use App\Models\ContractLocation;
use App\Models\MasterWork;
use App\Models\WeekPlans;
use App\Models\Works;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RencanaController extends Controller
{
    public function index()
    {
        $master = MasterWork::get();
        return view('pages.input_kontrak_rencana', ['data' => $master]);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $location = ContractLocation::create([
                'nama_kontrak'          => $request->nama_kontrak,
                'nilai_kontrak_lokasi' => $request->nilai_kontrak,
                'total_minggu'         => $request->durasi_minggu,
            ]);

            foreach ($request->items as $item) {
                $work = Works::create([
                    'contract_locations_id'    => $location->id,
                    'master_works_id'  => $item['master_works_id'],
                    'nilai_pekerjaan' => $item['nilai'],
                    'bobot'           => $item['bobot'],
                ]);

                foreach ($item['rencana_mingguan'] as $index => $nilai) {
                    WeekPlans::create([
                        'works_id'      => $work->id,
                        'minggu'     => $index + 1,
                        'nilai_rencana' => $nilai,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Data Baru Berhasil Dibuat!', 'redirect_url' => route('dashboard')], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function adendum($contract_locations_id)
    {
        $adendum = Adendum::where('contract_locations_id', $contract_locations_id)->get();
        return view('pages.adendum', ['contract_locations_id' => $contract_locations_id, 'data' => $adendum]);
    }
    public function input_adendum($contract_locations_id)
    {
        $master = MasterWork::get();
        return view('pages.input_adendum', ['master' => $master, 'contract_locations_id' => $contract_locations_id]);
    }

    public function store_adendum(Request $request)
    {
        try {
            DB::beginTransaction();

            $adendum = Adendum::create([
                'contract_locations_id'          => $request->contract_locations_id,
                'nomor_adendum'          => $request->nomor_adendum,
                'nilai_kontrak_adendum' => $request->nilai_kontrak_adendum,
                'total_minggu'         => $request->total_minggu,
            ]);

            foreach ($request->items as $item) {
                $work = Works::create([
                    'contract_locations_id'    => $request->contract_locations_id,
                    'adendums_id'     => $adendum->id,
                    'master_works_id'  => $item['master_works_id'],
                    'nilai_pekerjaan' => $item['nilai'],
                    'bobot'           => $item['bobot'],
                ]);
 
                foreach ($item['rencana_mingguan'] as $index => $nilai) {
                    WeekPlans::create([
                        'works_id'      => $work->id,
                        'minggu'     => $index + 1,
                        'nilai_rencana' => $nilai,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Data Baru Berhasil Dibuat!', 'redirect_url' => route('adendum', ['contract_locations_id' => $request->contract_locations_id])], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
