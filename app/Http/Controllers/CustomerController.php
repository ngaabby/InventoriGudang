<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customer.index', [
            'customers' => Customer::orderBy('kode_pelanggan')->get()
        ]);
    }

    public function getDataCustomer()
    {
        return response()->json([
            'success' => true,
            'data'    => Customer::orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer'            => 'required|string|max:100',
            'kategori_pelanggan'  => 'nullable|string|max:50',
            'alamat_perkampungan' => 'nullable|string|max:255',
            'nomor_telepon'       => 'required|string|max:20',
            'limit_piutang'       => 'nullable|numeric|min:0',
        ], [
            'customer.required'      => 'Form Nama Pelanggan / Warung Wajib Diisi!',
            'nomor_telepon.required' => 'Form Nomor Telepon Wajib Diisi!',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $customer = Customer::create([
            'kode_pelanggan'      => Customer::generateKode(),
            'customer'            => $request->customer,
            'kategori_pelanggan'  => $request->kategori_pelanggan ?: 'Warung Sembako',
            'alamat_perkampungan' => $request->alamat_perkampungan,
            'nomor_telepon'       => $request->nomor_telepon,
            'limit_piutang'       => $request->limit_piutang ?? 0,
            'saldo_piutang'       => 0,
            'user_id'             => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Pelanggan Berhasil Disimpan!',
            'data'    => $customer
        ]);
    }

    public function edit(Customer $customer)
    {
        return response()->json([
            'success' => true,
            'message' => 'Edit Data Pelanggan',
            'data'    => $customer
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $validator = Validator::make($request->all(), [
            'customer'            => 'required|string|max:100',
            'kategori_pelanggan'  => 'nullable|string|max:50',
            'alamat_perkampungan' => 'nullable|string|max:255',
            'nomor_telepon'       => 'required|string|max:20',
            'limit_piutang'       => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $customer->update([
            'customer'            => $request->customer,
            'kategori_pelanggan'  => $request->kategori_pelanggan ?: $customer->kategori_pelanggan,
            'alamat_perkampungan' => $request->alamat_perkampungan,
            'nomor_telepon'       => $request->nomor_telepon,
            'limit_piutang'       => $request->limit_piutang ?? $customer->limit_piutang,
            'user_id'             => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Pelanggan Berhasil Diperbarui!',
            'data'    => $customer
        ]);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data Pelanggan Berhasil Dihapus!'
        ]);
    }
}
