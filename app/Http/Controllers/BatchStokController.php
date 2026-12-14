<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BatchStok;
use App\Models\JurnalKeuangan;
use App\Models\Setting;
use App\Models\SusutStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchStokController extends Controller
{
    public function index(Request $request)
    {
        $batasHari = (int) Setting::getValue('batas_umur_batch_hari', 5);

        $query = BatchStok::with(['barang.satuan', 'supplier'])
            ->orderByRaw("CASE WHEN sisa_berat_kg > 0 THEN 0 ELSE 1 END")
            ->orderBy('tgl_masuk', 'asc') // FIFO order!
            ->orderBy('id', 'asc');

        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $batches   = $query->get();
        $barangs   = Barang::orderBy('nama_barang')->get();
        $riwayatSusut = SusutStok::with(['batchStok.barang', 'user'])->latest('tanggal')->latest('id')->take(50)->get();

        $warningBatches = $batches->filter(fn($b) => $b->is_warning_susut);
        $summary = [
            'aktif_count'     => $batches->where('sisa_berat_kg', '>', 0)->count(),
            'total_stok_kg'   => $batches->sum('sisa_berat_kg'),
            'warning_count'   => $warningBatches->count(),
            'total_susut_kg'  => $batches->sum('total_susut_kering_kg') + $batches->sum('total_busuk_kg'),
            'nilai_kerugian'  => SusutStok::sum('nilai_kerugian_hpp'),
        ];

        return view('batch-stok.index', compact('batches', 'barangs', 'riwayatSusut', 'warningBatches', 'summary', 'batasHari'));
    }

    /**
     * Proses 2.0 PRD: Pencatatan Susut Bobot Kering & Barang Busuk (Waste Mark-Down)
     */
    public function catatSusut(Request $request, BatchStok $batchStok)
    {
        $maxBerat = (float) $batchStok->sisa_berat_kg;
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'jenis'      => 'required|in:Susut Kering,Barang Busuk',
            'berat_kg'   => "required|numeric|min:0.01|max:{$maxBerat}",
            'keterangan' => 'nullable|string|max:500',
        ], [
            'berat_kg.max' => "Berat susut tidak boleh melebihi sisa stok batch ({$maxBerat} kg)!",
        ]);

        DB::transaction(function () use ($batchStok, $validated) {
            $berat = round((float) $validated['berat_kg'], 2);
            $nilaiKerugian = round($berat * (float) $batchStok->harga_beli_per_kg, 2);

            SusutStok::create([
                'batch_stok_id'      => $batchStok->id,
                'tanggal'            => $validated['tanggal'],
                'jenis'              => $validated['jenis'],
                'berat_kg'           => $berat,
                'nilai_kerugian_hpp' => $nilaiKerugian,
                'keterangan'         => $validated['keterangan'] ?? null,
                'user_id'            => auth()->id(),
            ]);

            $batchStok->sisa_berat_kg = max(0, round((float) $batchStok->sisa_berat_kg - $berat, 2));
            if ($validated['jenis'] === 'Susut Kering') {
                $batchStok->total_susut_kering_kg = round((float) $batchStok->total_susut_kering_kg + $berat, 2);
            } else {
                $batchStok->total_busuk_kg = round((float) $batchStok->total_busuk_kg + $berat, 2);
            }
            $batchStok->refreshStatus();

            if ($batchStok->barang) {
                $batchStok->barang->syncStokFromBatches();
            }

            // Otomatis mencatat beban susut/waste ke JurnalKeuangan agar membebani HPP
            JurnalKeuangan::record(
                'Keluar',
                'Beban Susut Gudang',
                $nilaiKerugian,
                "{$validated['jenis']} {$berat} kg pada {$batchStok->kode_batch} ({$batchStok->barang?->nama_barang})",
                $batchStok->kode_batch,
                null,
                auth()->id(),
                $validated['tanggal']
            );
        });

        return back()->with('success', 'Pencatatan susut/waste berhasil disimpan & otomatis membebani HPP di Jurnal Keuangan!');
    }

    /**
     * Temporal Event 1 PRD: Stock Opname Berkala (Pencocokan Fisik vs Sistem)
     */
    public function stockOpname(Request $request, BatchStok $batchStok)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'berat_fisik_kg' => 'required|numeric|min:0',
            'keterangan'     => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($batchStok, $validated) {
            $fisik   = round((float) $validated['berat_fisik_kg'], 2);
            $sistem  = round((float) $batchStok->sisa_berat_kg, 2);
            $selisih = round($sistem - $fisik, 2); // positif berarti stok fisik lebih sedikit (susut)

            if (abs($selisih) >= 0.01) {
                $nilaiKerugian = $selisih > 0 ? round($selisih * (float) $batchStok->harga_beli_per_kg, 2) : 0;

                SusutStok::create([
                    'batch_stok_id'      => $batchStok->id,
                    'tanggal'            => $validated['tanggal'],
                    'jenis'              => 'Stock Opname',
                    'berat_kg'           => $selisih,
                    'nilai_kerugian_hpp' => $nilaiKerugian,
                    'keterangan'         => (($validated['keterangan'] ?? null) ?: 'Penyesuaian Stock Opname') . " (Sistem: {$sistem} kg -> Fisik: {$fisik} kg)",
                    'user_id'            => auth()->id(),
                ]);

                if ($selisih > 0) {
                    $batchStok->total_susut_kering_kg = round((float) $batchStok->total_susut_kering_kg + $selisih, 2);
                    JurnalKeuangan::record(
                        'Keluar',
                        'Beban Susut Gudang',
                        $nilaiKerugian,
                        "Adjustment Stock Opname -{$selisih} kg pada {$batchStok->kode_batch}",
                        $batchStok->kode_batch,
                        null,
                        auth()->id(),
                        $validated['tanggal']
                    );
                }

                $batchStok->sisa_berat_kg = $fisik;
                $batchStok->refreshStatus();

                if ($batchStok->barang) {
                    $batchStok->barang->syncStokFromBatches();
                }
            }
        });

        return back()->with('success', 'Stock Opname berhasil dicatat & saldo stok disesuaikan!');
    }
}
