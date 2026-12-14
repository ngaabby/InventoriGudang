<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BatchStok;
use App\Models\JurnalKeuangan;
use App\Models\Pembelian;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembelian::with(['supplier', 'barang', 'batchStok', 'user'])->latest('tanggal_pembelian')->latest('id');

        if ($request->filled('status_lunas')) {
            $query->where('status_lunas', $request->status_lunas);
        }
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $pembelians = $query->get();
        $suppliers  = Supplier::orderBy('supplier')->get();
        $barangs    = Barang::with('satuan')->orderBy('nama_barang')->get();

        $summary = [
            'total_po'        => $pembelians->count(),
            'total_nilai'     => $pembelians->sum('total_bayar'),
            'total_berat_kg'  => $pembelians->sum('berat_timbang_gudang_kg'),
            'total_hutang'    => $pembelians->sum(fn($p) => $p->sisa_hutang),
        ];

        return view('pembelian.index', compact('pembelians', 'suppliers', 'barangs', 'summary'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pembelian'       => 'required|date',
            'supplier_id'             => 'required|exists:suppliers,id',
            'barang_id'               => 'required|exists:barangs,id',
            'berat_nota_kg'           => 'required|numeric|min:0.01',
            'berat_timbang_gudang_kg' => 'required|numeric|min:0.01',
            'grade'                   => 'required|in:Super,Medium,Campur/Reject',
            'harga_beli_per_kg'       => 'required|numeric|min:1',
            'biaya_angkut_awal'       => 'nullable|numeric|min:0',
            'status_bayar'            => 'required|in:Tunai,Tempo',
            'jumlah_dibayar'          => 'nullable|numeric|min:0',
            'catatan'                 => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $beratNota    = round((float) $validated['berat_nota_kg'], 2);
            $beratGudang  = round((float) $validated['berat_timbang_gudang_kg'], 2);
            $selisih      = round($beratGudang - $beratNota, 2);
            $hargaPerKg   = round((float) $validated['harga_beli_per_kg'], 2);
            $biayaAngkut  = round((float) ($validated['biaya_angkut_awal'] ?? 0), 2);
            $totalBayar   = round(($beratNota * $hargaPerKg) + $biayaAngkut, 2);
            $hppAwalPerKg = round($totalBayar / $beratGudang, 2);

            if ($validated['status_bayar'] === 'Tunai') {
                $jumlahDibayar = $totalBayar;
                $statusLunas   = 'Lunas';
            } else {
                $jumlahDibayar = min($totalBayar, round((float) ($validated['jumlah_dibayar'] ?? 0), 2));
                $statusLunas   = $jumlahDibayar >= $totalBayar ? 'Lunas' : 'Belum Lunas';
            }

            // 1. Auto-generate BatchStok (FIFO) — Proses 1.0 PRD
            $kodeBatch = BatchStok::generateKode($validated['tanggal_pembelian']);
            $batch = BatchStok::create([
                'kode_batch'            => $kodeBatch,
                'barang_id'             => $validated['barang_id'],
                'supplier_id'           => $validated['supplier_id'],
                'tgl_masuk'             => $validated['tanggal_pembelian'],
                'grade'                 => $validated['grade'],
                'berat_awal_kg'         => $beratGudang,
                'sisa_berat_kg'         => $beratGudang,
                'total_susut_kering_kg' => 0,
                'total_busuk_kg'        => 0,
                'harga_beli_per_kg'     => $hppAwalPerKg,
                'status'                => 'Aktif',
                'user_id'               => auth()->id(),
            ]);

            // 2. Create Pembelian (PO & Penerimaan)
            $kodePO = Pembelian::generateKode($validated['tanggal_pembelian']);
            $pembelian = Pembelian::create([
                'kode_pembelian'          => $kodePO,
                'tanggal_pembelian'       => $validated['tanggal_pembelian'],
                'supplier_id'             => $validated['supplier_id'],
                'barang_id'               => $validated['barang_id'],
                'batch_stok_id'           => $batch->id,
                'berat_nota_kg'           => $beratNota,
                'berat_timbang_gudang_kg' => $beratGudang,
                'selisih_timbang_kg'      => $selisih,
                'grade'                   => $validated['grade'],
                'harga_beli_per_kg'       => $hargaPerKg,
                'biaya_angkut_awal'       => $biayaAngkut,
                'total_bayar'             => $totalBayar,
                'hpp_awal_per_kg'         => $hppAwalPerKg,
                'status_bayar'            => $validated['status_bayar'],
                'jumlah_dibayar'          => $jumlahDibayar,
                'status_lunas'            => $statusLunas,
                'catatan'                 => $validated['catatan'] ?? null,
                'user_id'                 => auth()->id(),
            ]);

            // 3. Sync total stock on Barang
            $barang = Barang::find($validated['barang_id']);
            if ($barang) {
                $barang->syncStokFromBatches();
            }
            $batch->refreshStatus();

            // 4. Record cash outflow in JurnalKeuangan if paid > 0
            if ($jumlahDibayar > 0) {
                $jenisAkun = $validated['status_bayar'] === 'Tunai' ? 'Pembelian Komoditas' : 'Pembayaran Hutang Supplier';
                $ket = ($validated['status_bayar'] === 'Tunai' ? 'Pembelian Tunai ' : 'DP Pembelian Tempo ')
                    . ($barang->nama_barang ?? '') . " ({$beratGudang} kg, Batch {$kodeBatch})";
                JurnalKeuangan::record(
                    'Keluar',
                    $jenisAkun,
                    $jumlahDibayar,
                    $ket,
                    $pembelian->kode_pembelian,
                    null,
                    auth()->id(),
                    $validated['tanggal_pembelian']
                );
            }
        });

        return redirect()->route('pembelian.index')->with('success', 'Transaksi Pembelian & Kode Batch FIFO berhasil dibuat!');
    }

    public function bayarHutang(Request $request, Pembelian $pembelian)
    {
        $sisa = $pembelian->sisa_hutang;
        $validated = $request->validate([
            'nominal_bayar' => "required|numeric|min:1|max:{$sisa}",
            'keterangan'    => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($pembelian, $validated) {
            $bayar = round((float) $validated['nominal_bayar'], 2);
            $pembelian->jumlah_dibayar = round((float) $pembelian->jumlah_dibayar + $bayar, 2);
            if ($pembelian->jumlah_dibayar >= (float) $pembelian->total_bayar) {
                $pembelian->jumlah_dibayar = $pembelian->total_bayar;
                $pembelian->status_lunas = 'Lunas';
            }
            $pembelian->save();

            JurnalKeuangan::record(
                'Keluar',
                'Pembayaran Hutang Supplier',
                $bayar,
                ($validated['keterangan'] ?? null) ?: "Pelunasan hutang supplier {$pembelian->supplier?->supplier} ({$pembelian->kode_pembelian})",
                $pembelian->kode_pembelian
            );
        });

        return back()->with('success', 'Pembayaran hutang supplier berhasil dicatat ke Jurnal Keuangan!');
    }

    public function print(Pembelian $pembelian)
    {
        $pembelian->load(['supplier', 'barang.satuan', 'batchStok', 'user']);
        $dompdf = new Dompdf();
        $html = view('pembelian.print', compact('pembelian'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"Nota-{$pembelian->kode_pembelian}.pdf\"",
        ]);
    }
}
