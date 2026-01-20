<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contract = Contract::paginate(10);
        return view('pages.kontrak_utama', compact('contract'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_kontrak' => 'required|unique:contracts,nomor_kontrak',
            'nilai_kontrak' => 'required|numeric',
            'nama_ppk' => 'required|string|max:255',
            'unit_kerja' => 'required',
            'konstruksi' => 'required',
            'tanggal_kontrak' => 'required|date',
            'nomor_spmk' => 'required',
            'tanggal_spmk' => 'required|date',
        ]);

        Contract::create($data);

        return redirect()->route('kontrak_utama.index')->with('success', 'Kontrak berhasil ditambahkan');
    }
}
