<?php

namespace App\Http\Controllers;

use App\Models\Adendum;
use App\Models\ContractLocation;
use App\Models\MasterWork;
use App\Models\WeekPlans;
use App\Models\Works;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdendumController extends Controller
{
    public function index($contract_locations_id)
    {
        $id = decrypt($contract_locations_id);
        $namaKontrak = ContractLocation::where('id', $id)->value('nama_kontrak');
        $adendum = Adendum::where('contract_locations_id', $id)->paginate(10);
        return view('pages.adendum', compact('id', 'namaKontrak', 'adendum'));
    }

    public function create($contract_locations_id)
    {
        $id = decrypt($contract_locations_id);
        $data = MasterWork::get();
        return view('pages.input_adendum', compact('id', 'data'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $adendum = Adendum::create(
                [
                    'nomor_adendum' => $request->nomor_adendum,
                    'contract_locations_id' => $request->contract_locations_id,
                    'nilai_kontrak_adendum' => $request->nilai_kontrak,
                    'total_minggu' => $request->total_minggu,
                ]
            );

            foreach ($request->data as $data) {
                $work = Works::create([
                    'contract_locations_id' => $request->contract_locations_id,
                    'master_works_id' => $data['master_works_id'],
                    'nilai_pekerjaan' => $data['nilai'],
                    'bobot' => $data['bobot'],
                ]);

                foreach ($data['rencana_mingguan'] as $index => $nilai) {
                    WeekPlans::create([
                        'works_id' => $work->id,
                        'minggu' => $index + 1,
                        'nilai_rencana' => $nilai
                    ]);
                }
            }

            DB::commit();

            return response()->json(['message' => 'Adendum Baru Berhasil Dibuat!', 'redirect_url' => route('adendum.index', ['contract_locations_id' => encrypt($request->contract_locations_id)])], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
