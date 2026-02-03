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

        return view('pages.rencana.kontrak_lokasi', compact('id', 'location', 'nomorKontrak'));
    }

    public function create($contract_id)
    {
        $id = decrypt($contract_id);
        $data = MasterWork::get();
        $contract = Contract::findOrFail($id);

        return view('pages.rencana.input_kontrak_lokasi', compact('id', 'data', 'contract'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $contractLocation = ContractLocation::create(
                [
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
                    'locations_id' => $contractLocation->id,
                    'master_works_id' => $data['master_works_id'],
                    'nilai_pekerjaan' => $data['nilai'],
                    'bobot' => $data['bobot'],
                ]);

                foreach ($data['rencana_mingguan'] as $index => $nilai) {
                    WeekPlans::create([
                        'works_id' => $work->id,
                        'minggu' => $index + 1,
                        'nilai_rencana' => $nilai,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['message' => 'Data Baru Berhasil Dibuat!', 'redirect_url' => route('kontrak_lokasi.index', ['contract_id' => encrypt($request->contract_id)])], 200);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['message' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
        }
    }

    public function edit($location_id, $contract_id)
    {
        $id_contract = decrypt($contract_id);
        $id = decrypt($location_id);
        $data = MasterWork::all();
        $location = ContractLocation::with(['works.weekPlans'])->findOrFail($id);

        $existingData = $location->works->map(function ($work) {
            $row = [
                $work->master_works_id,
                $work->nilai_pekerjaan,
                $work->bobot,
            ];
            foreach ($work->weekPlans as $plan) {
                $row[] = $plan->nilai_rencana;
            }

            return $row;
        });

        return view('pages.rencana.edit_kontrak_lokasi', compact('location', 'data', 'existingData', 'id_contract'));
    }

    public function view($location_id)
    {
        $id = decrypt($location_id);
        $data = MasterWork::all();
        $location = ContractLocation::with(['works.weekPlans'])->findOrFail($id);

        $existingData = $location->works->map(function ($work) {
            $row = [
                $work->master_works_id,
                $work->nilai_pekerjaan,
                $work->bobot,
            ];
            foreach ($work->weekPlans as $plan) {
                $row[] = $plan->nilai_rencana;
            }

            return $row;
        });

        return view('pages.rencana.view_kontrak_lokasi', compact('location', 'data', 'existingData'));
    }

    public function update(Request $request, $location_id, $contract_id)
    {
        // 1. Validasi Input
        $request->validate([
            'provinsi' => 'required',
            'kota' => 'required',
            'nilai_kontrak' => 'required|numeric',
            'total_minggu' => 'required|integer',
            'data' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            // 2. Update Data Lokasi (Parent)
            $location = ContractLocation::findOrFail($location_id);
            $location->update([
                'provinsi' => $request->provinsi,
                'kota' => $request->kota,
                'kecamatan' => $request->kecamatan,
                'desa' => $request->desa,
                'nilai_kontrak' => $request->nilai_kontrak,
                'total_minggu' => $request->total_minggu,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            // 3. Hapus Data Lama (Works & WeekPlans) untuk Re-insert
            // Ini cara paling aman jika ada perubahan struktur baris/minggu
            foreach ($location->works as $work) {
                $work->weekPlans()->delete(); // Hapus rencana mingguan
                $work->delete(); // Hapus uraian pekerjaan
            }

            // 4. Simpan Data Baru dari JSpreadsheet
            foreach ($request->data as $item) {
                // Simpan Uraian Pekerjaan
                $work = Works::create([
                    'locations_id' => $location->id,
                    'master_works_id' => $item['master_works_id'],
                    'nilai_pekerjaan' => $item['nilai_pekerjaan'],
                    'bobot' => $item['bobot'],
                ]);

                // Simpan Rencana Mingguan (M1, M2, dst)
                if (isset($item['rencana_mingguan'])) {
                    foreach ($item['rencana_mingguan'] as $index => $nilaiMinggu) {
                        WeekPlans::create([
                            'works_id' => $work->id,
                            'minggu' => $index + 1,
                            'nilai_rencana' => (float) $nilaiMinggu,
                        ]);
                    }
                }

            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data lokasi dan rencana kerja berhasil diperbarui!',
                'redirect_url' => route('kontrak_lokasi.index', ['contract_id' => encrypt($contract_id)]),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function remove($contract_id)
    {
        $data = ContractLocation::findOrFail(decrypt($contract_id));
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lokasi Berhasil Dihapus',
        ]);
    }
}
