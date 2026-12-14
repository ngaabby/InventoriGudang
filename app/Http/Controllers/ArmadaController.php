<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index()
    {
        $armadas = Armada::withCount('pengeluaranGudangs')->orderBy('kode_armada')->get();
        return view('armada.index', compact('armadas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor'        => 'required|string|max:20|unique:armadas,plat_nomor',
            'jenis_kendaraan'   => 'required|in:Pikap,Truk_Engkel,Motor_Gandeng',
            'kapasitas_kg'      => 'required|numeric|min:50|max:10000',
            'tgl_stnk'          => 'nullable|date',
            'tgl_kir'           => 'nullable|date',
            'konsumsi_bbm_km_l' => 'nullable|numeric|min:1',
            'status'            => 'required|in:Tersedia,Beroperasi,Perawatan',
            'catatan'           => 'nullable|string|max:500',
        ]);

        $validated['kode_armada'] = Armada::generateKode();
        Armada::create($validated);

        return redirect()->route('armada.index')->with('success', 'Data Armada berhasil ditambahkan!');
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'plat_nomor'        => 'required|string|max:20|unique:armadas,plat_nomor,' . $armada->id,
            'jenis_kendaraan'   => 'required|in:Pikap,Truk_Engkel,Motor_Gandeng',
            'kapasitas_kg'      => 'required|numeric|min:50|max:10000',
            'tgl_stnk'          => 'nullable|date',
            'tgl_kir'           => 'nullable|date',
            'konsumsi_bbm_km_l' => 'nullable|numeric|min:1',
            'status'            => 'required|in:Tersedia,Beroperasi,Perawatan',
            'catatan'           => 'nullable|string|max:500',
        ]);

        $armada->update($validated);
        return redirect()->route('armada.index')->with('success', 'Data Armada berhasil diperbarui!');
    }

    public function destroy(Armada $armada)
    {
        if ($armada->pengeluaranGudangs()->exists()) {
            return back()->withErrors(['armada' => 'Armada tidak dapat dihapus karena memiliki riwayat dispatch pengiriman.']);
        }
        $armada->delete();
        return redirect()->route('armada.index')->with('success', 'Data Armada berhasil dihapus!');
    }
}
