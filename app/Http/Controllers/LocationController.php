<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractLocation;
use App\Models\MasterWork;
use App\Models\WeekPlans;
use App\Models\Works;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index($contract_id)
    {
        $id = decrypt($contract_id);
        $location = ContractLocation::where('contracts_id', $id)->paginate(10);
        $nomorKontrak = Contract::where('id', $id)->value('nomor_kontrak');
        return view('pages.kontrak_lokasi', compact('id', 'location', 'nomorKontrak'));
    }

    public function create($contract_id)
    {
        $id = decrypt($contract_id);
        $data = MasterWork::get();
        return view('pages.input_kontrak_lokasi', compact('id', 'data'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $contractLocation = ContractLocation::create(
                [
                    'nama_kontrak' => $request->nama_kontrak,
                    'contracts_id' => $request->contract_id,
                    'nilai_kontrak' => $request->nilai_kontrak,
                    'total_minggu' => $request->total_minggu,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'desa' => $request->desa,
                    'kecamatan' => $request->kecamatan,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                ]
            );

            foreach ($request->data as $data) {
                $work = Works::create([
                    'contract_locations_id' => $contractLocation->id,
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

            return response()->json(['message' => 'Data Baru Berhasil Dibuat!', 'redirect_url' => route('kontrak_lokasi.index', ['contract_id' => encrypt($request->contract_id)])], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function dashboardKNMP()
    {
        $data = ContractLocation::get();
        dd($data);
        return view('pages.sebaran_knmp', compact('data'));
    }
}
