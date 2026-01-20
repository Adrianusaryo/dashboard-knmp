<?php

namespace App\Http\Controllers;

use App\Models\MasterWork;
use Illuminate\Http\Request;

class MasterWorkController extends Controller
{
    public function index()
    {
        $dataMaster = MasterWork::paginate(10);
        return view('pages.master_pekerjaan', compact('dataMaster'));
    }

    public function createUpdate(Request $request)
    {
        $data = $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);
        $masterId = $request->id_master ? decrypt($request->id_master) : null;
        MasterWork::updateOrCreate(
            ['id' => $masterId],
            [
                'nama_pekerjaan' => $request->nama_pekerjaan,
                'deskripsi' => $request->deskripsi
            ]
        );
        return redirect()->route('master_pekerjaan.index')->with('success', 'Pekerjaan berhasil disimpan');
    }

    public function remove($id)
    {
        $data = MasterWork::findOrFail(decrypt($id));
        $data->delete();
        return response()->json([
            'success' => true,
            'message' => 'Pekerjaan berhasil dihapus'
        ]);
    }
}
