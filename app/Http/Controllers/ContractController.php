<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\MasterPeriod;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contract = Contract::with('master_period')->paginate(10);
        $master_periods = MasterPeriod::get();

        return view('pages.rencana.kontrak_utama', compact('contract', 'master_periods'));
    }

    public function createUpdate(Request $request)
    {
        $contractId = $request->id_contract ? decrypt($request->id_contract) : null;
        $validated = $request->validate([
            'nama_kegiatan' => 'string',
            'nomor_kontrak' => 'required|unique:contracts,nomor_kontrak,'.$contractId,
            'nilai_kontrak' => 'required|numeric',
            'nama_ppk' => 'required|string|max:255',
            'unit_kerja' => 'required',
            'konstruksi' => 'required',
            'tanggal_kontrak' => 'required|date',
            'master_periods_id' => 'exists:master_periods,id',
            'nomor_spmk' => 'required',
            'tanggal_spmk' => 'required|date',
        ]);

        Contract::updateOrCreate(
            ['id' => $contractId],
            $validated
        );

        return redirect()->route('kontrak_utama.index')->with('success', 'Kontrak berhasil ditambahkan');
    }

    public function remove($id)
    {
        $data = Contract::findOrFail(decrypt($id));
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kontrak berhasil dihapus',
        ]);
    }
}
