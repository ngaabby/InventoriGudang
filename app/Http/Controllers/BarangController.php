<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Barang;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    public function index()
    {
        return view('barang.index', [
            'barangs'       => Barang::with(['jenis', 'satuan'])->get(),
            'jenis_barangs' => Jenis::all(),
            'satuans'       => Satuan::all()
        ]);
    }

    public function getDataBarang()
    {
        return response()->json([
            'success' => true,
            'data'    => Barang::with(['jenis', 'satuan'])->get()
        ]);
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang'   => 'required',
            'deskripsi'     => 'required',
            'gambar'        => 'nullable|mimes:jpeg,png,jpg,webp',
            'stok_minimum'  => 'required|numeric|min:0',
            'jenis_id'      => 'required',
            'satuan_id'     => 'required'
        ], [
            'nama_barang.required'  => 'Form Nama Komoditas Wajib Diisi!',
            'deskripsi.required'    => 'Form Deskripsi Wajib Diisi!',
            'gambar.mimes'          => 'Format gambar harus jpeg, png, jpg, atau webp!',
            'stok_minimum.required' => 'Form Stok Minimum Wajib Diisi!',
            'jenis_id.required'     => 'Pilih Jenis Komoditas!',
            'satuan_id.required'    => 'Pilih Satuan Komoditas!'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $path       = 'gambar-barang/';
            $file       = $request->file('gambar');
            $fileName   = time() . '_' . $file->getClientOriginalName();
            $file->storeAs($path, $fileName, 'public');
            $gambarPath = $path . $fileName;
        }

        $kode = 'KMD-' . str_pad((string) (Barang::count() + 1), 3, '0', STR_PAD_LEFT);
        $barang = Barang::create([
            'kode_barang'            => $kode,
            'nama_barang'            => $request->nama_barang,
            'deskripsi'              => $request->deskripsi,
            'user_id'                => auth()->id(),
            'gambar'                 => $gambarPath,
            'stok_minimum'           => round((float) $request->stok_minimum, 2),
            'toleransi_susut_persen' => $request->toleransi_susut_persen ?? 2.00,
            'harga_jual_default'     => $request->harga_jual_default ?? 0,
            'jenis_id'               => $request->jenis_id,
            'satuan_id'              => $request->satuan_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Komoditas Berhasil Disimpan!',
            'data'    => $barang
        ]);
    }

    public function show(Barang $barang)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail Data Komoditas',
            'data'    => $barang
        ]);
    }

    public function edit(Barang $barang)
    {
        return response()->json([
            'success' => true,
            'message' => 'Edit Data Komoditas',
            'data'    => $barang
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang'  => 'required',
            'deskripsi'    => 'required',
            'gambar'       => 'nullable|mimes:jpeg,png,jpg,webp',
            'stok_minimum' => 'required|numeric|min:0',
            'jenis_id'     => 'required',
            'satuan_id'    => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $path = $barang->gambar;
        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $file     = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('gambar-barang/', $fileName, 'public');
            $path     = 'gambar-barang/' . $fileName;
        }

        $barang->update([
            'nama_barang'  => $request->nama_barang,
            'stok_minimum' => round((float) $request->stok_minimum, 2),
            'deskripsi'    => $request->deskripsi,
            'user_id'      => auth()->id(),
            'gambar'       => $path,
            'jenis_id'     => $request->jenis_id,
            'satuan_id'    => $request->satuan_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Komoditas Berhasil Diperbarui!',
            'data'    => $barang
        ]);
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Komoditas Berhasil Dihapus!'
        ]);
    }
}
