<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function index()
    {
        return view('supplier.index', [
            'suppliers' => Supplier::orderBy('kode_supplier')->get()
        ]);
    }

    public function getDataSupplier()
    {
        return response()->json([
            'success' => true,
            'data'    => Supplier::orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier'      => 'required|string|max:100',
            'kategori'      => 'nullable|in:Petani,Tengkulak,Pasar_Induk',
            'lokasi'        => 'nullable|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
        ], [
            'supplier.required'      => 'Form Nama Supplier / Petani Wajib Diisi!',
            'nomor_telepon.required' => 'Form Nomor Telepon Wajib Diisi!',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $supplier = Supplier::create([
            'kode_supplier' => Supplier::generateKode(),
            'supplier'      => $request->supplier,
            'kategori'      => $request->kategori ?: 'Pasar_Induk',
            'lokasi'        => $request->lokasi,
            'nomor_telepon' => $request->nomor_telepon,
            'user_id'       => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Supplier Berhasil Disimpan!',
            'data'    => $supplier
        ]);
    }

    public function edit(Supplier $supplier)
    {
        return response()->json([
            'success' => true,
            'message' => 'Edit Data Supplier',
            'data'    => $supplier
        ]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validator = Validator::make($request->all(), [
            'supplier'      => 'required|string|max:100',
            'kategori'      => 'nullable|in:Petani,Tengkulak,Pasar_Induk',
            'lokasi'        => 'nullable|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $supplier->update([
            'supplier'      => $request->supplier,
            'kategori'      => $request->kategori ?: $supplier->kategori,
            'lokasi'        => $request->lokasi,
            'nomor_telepon' => $request->nomor_telepon,
            'user_id'       => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Supplier Berhasil Diperbarui!',
            'data'    => $supplier
        ]);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data Supplier Berhasil Dihapus!'
        ]);
    }
}
