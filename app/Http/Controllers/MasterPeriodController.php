<?php

namespace App\Http\Controllers;

use App\Models\MasterPeriod;
use Illuminate\Http\Request;

class MasterPeriodController extends Controller
{
    public function index()
    {
        $dataTahapan = MasterPeriod::paginate(10);

        return view('pages.master.master_tahapan', compact('dataTahapan'));
    }

    public function createUpdate(Request $request)
    {
        $validated = $request->validate([
            'nama_tahap' => 'required|string|max:255',
            'tahun' => 'required|integer|min:2020|max:2099',
        ]);

        $masterId = $request->id_master ? decrypt($request->id_master) : null;
        MasterPeriod::updateOrCreate(
            ['id' => $masterId],
            $validated
        );

        return redirect()->route('master_period.index')->with('success', 'Tahapan berhasil disimpan');
    }

    public function remove($id)
    {
        $data = MasterPeriod::findOrFail(decrypt($id));
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tahapan berhasil dihapus',
        ]);
    }
}
