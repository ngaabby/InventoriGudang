<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\BatchStok;
use App\Models\JurnalKeuangan;
use App\Models\PengeluaranGudang;
use App\Models\User;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengeluaranGudangController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = PengeluaranGudang::with(['armada', 'driver', 'batchStok', 'barang', 'penjualanHarians', 'setoranKas'])
            ->latest('tgl_muat')->latest('id');

        if ($user->hasRole('driver')) {
            $query->where('driver_id', $user->id);
        }

        $dispatches = $query->get();

        // FIFO ordered active batches (oldest first)
        $batches = BatchStok::with('barang')
            ->where('sisa_berat_kg', '>', 0)
            ->orderBy('tgl_masuk', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $armadas = Armada::where('status', '!=', 'Perawatan')->orderBy('kode_armada')->get();
        $drivers = User::whereHas('role', fn($q) => $q->whereIn('role', ['driver', 'superadmin']))
            ->where('status_aktif', true)
            ->orderBy('name')
            ->get();

        return view('dispatch.index', compact('dispatches', 'batches', 'armadas', 'drivers'));
    }

    /**
     * Check-Out Pagi (Handover / Dispatch Stok FIFO ke Armada)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tgl_muat'           => 'required|date',
            'armada_id'          => 'required|exists:armadas,id',
            'driver_id'          => 'required|exists:users,id',
            'batch_stok_id'      => 'required|exists:batch_stoks,id',
            'rute_wilayah'       => 'required|string|max:150',
            'berat_dimuat_kg'    => 'required|numeric|min:0.01',
            'harga_jual_rencana' => 'required|numeric|min:1',
            'catatan'            => 'nullable|string|max:500',
        ]);

        $batch  = BatchStok::with('barang')->findOrFail($validated['batch_stok_id']);
        $armada = Armada::findOrFail($validated['armada_id']);
        $berat  = round((float) $validated['berat_dimuat_kg'], 2);

        if ($berat > (float) $batch->sisa_berat_kg) {
            return back()->withErrors(['berat_dimuat_kg' => "Berat muatan ({$berat} kg) melebihi sisa stok batch {$batch->kode_batch} ({$batch->sisa_berat_kg} kg)!"]);
        }
        if ($berat > (float) $armada->kapasitas_kg) {
            return back()->withErrors(['berat_dimuat_kg' => "Berat muatan ({$berat} kg) melebihi kapasitas armada {$armada->plat_nomor} ({$armada->kapasitas_kg} kg)!"]);
        }

        DB::transaction(function () use ($validated, $batch, $armada, $berat) {
            PengeluaranGudang::create([
                'kode_dispatch'      => PengeluaranGudang::generateKode($validated['tgl_muat']),
                'tgl_muat'           => $validated['tgl_muat'],
                'armada_id'          => $armada->id,
                'driver_id'          => $validated['driver_id'],
                'batch_stok_id'      => $batch->id,
                'barang_id'          => $batch->barang_id,
                'rute_wilayah'       => $validated['rute_wilayah'],
                'berat_dimuat_kg'    => $berat,
                'harga_jual_rencana' => round((float) $validated['harga_jual_rencana'], 2),
                'verifikasi_driver'  => false,
                'status'             => 'Menunggu Verifikasi',
                'catatan'            => $validated['catatan'] ?? null,
                'user_id'            => auth()->id(),
            ]);

            // Deduct from BatchStok & sync Barang.stok
            $batch->sisa_berat_kg = max(0, round((float) $batch->sisa_berat_kg - $berat, 2));
            $batch->refreshStatus();
            if ($batch->barang) {
                $batch->barang->syncStokFromBatches();
            }

            $armada->update(['status' => 'Beroperasi']);
        });

        return redirect()->route('dispatch.index')->with('success', 'Handover / Dispatch muatan pagi berhasil dicatat! Menunggu verifikasi dua arah dari Driver.');
    }

    /**
     * Verifikasi Dua Arah oleh Driver / Staf Gudang
     */
    public function verifikasiDriver(PengeluaranGudang $dispatch)
    {
        if ($dispatch->status !== 'Menunggu Verifikasi') {
            return back()->withErrors(['status' => 'Muatan ini sudah diverifikasi sebelumnya.']);
        }

        $dispatch->update([
            'verifikasi_driver'       => true,
            'waktu_verifikasi_driver' => now(),
            'status'                  => 'Berjalan',
        ]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Handover muatan berhasil diverifikasi!']);
        }
        return back()->with('success', "Muatan {$dispatch->kode_dispatch} telah diverifikasi Driver & berstatus Berjalan!");
    }

    /**
     * Check-In Sore: Input Sisa Muatan Kembali & Kalkulasi Susut Jalan Otomatis
     * Formula: Berat_Dimuat = Total_Terjual + Sisa_Kembali + Susut_Jalan
     */
    public function checkInSore(Request $request, PengeluaranGudang $dispatch)
    {
        if (!in_array($dispatch->status, ['Berjalan', 'Menunggu Verifikasi'])) {
            return back()->withErrors(['status' => 'Dispatch ini sudah selesai check-in / direkonsiliasi.']);
        }

        $terjual = $dispatch->total_terjual_kg;
        $maxSisa = max(0, round((float) $dispatch->berat_dimuat_kg - $terjual, 2));

        $validated = $request->validate([
            'sisa_kembali_kg' => "required|numeric|min:0|max:{$maxSisa}",
            'bbm_liter'       => 'nullable|numeric|min:0',
            'catatan'         => 'nullable|string|max:500',
        ], [
            'sisa_kembali_kg.max' => "Sisa kembali tidak boleh melebihi sisa muatan belum terjual ({$maxSisa} kg)!",
        ]);

        DB::transaction(function () use ($dispatch, $validated, $terjual) {
            $sisaKembali = round((float) $validated['sisa_kembali_kg'], 2);
            $susutJalan  = max(0, round((float) $dispatch->berat_dimuat_kg - $terjual - $sisaKembali, 2));

            $dispatch->update([
                'sisa_kembali_kg' => $sisaKembali,
                'susut_jalan_kg'  => $susutJalan,
                'bbm_liter'       => isset($validated['bbm_liter']) ? round((float) $validated['bbm_liter'], 2) : null,
                'waktu_checkin'   => now(),
                'status'          => 'Selesai Check-In',
                'verifikasi_driver' => true,
                'catatan'         => ($validated['catatan'] ?? null) ?: $dispatch->catatan,
            ]);

            // Return remaining cargo to FIFO batch & sync Barang.stok
            $batch = $dispatch->batchStok;
            if ($batch && $sisaKembali > 0) {
                $batch->sisa_berat_kg = round((float) $batch->sisa_berat_kg + $sisaKembali, 2);
                $batch->refreshStatus();
                if ($batch->barang) {
                    $batch->barang->syncStokFromBatches();
                }
            }

            // Record road shrinkage loss into JurnalKeuangan (membebani HPP / Laba Kotor)
            if ($susutJalan > 0 && $batch) {
                $kerugianJalan = round($susutJalan * (float) $batch->harga_beli_per_kg, 2);
                JurnalKeuangan::record(
                    'Keluar',
                    'Beban Susut Jalan',
                    $kerugianJalan,
                    "Susut jalan {$susutJalan} kg ({$dispatch->barang?->nama_barang}) pada {$dispatch->kode_dispatch}",
                    $dispatch->kode_dispatch
                );
            }

            // Release armada back to Tersedia if no other active dispatch
            $armada = $dispatch->armada;
            if ($armada) {
                $otherActive = PengeluaranGudang::where('armada_id', $armada->id)
                    ->whereIn('status', ['Menunggu Verifikasi', 'Berjalan'])
                    ->exists();
                if (!$otherActive) {
                    $armada->update(['status' => 'Tersedia']);
                }
            }
        });

        return back()->with('success', "Check-in sore {$dispatch->kode_dispatch} selesai! Sisa barang dikembalikan ke stok & siap direkonsiliasi Finance.");
    }

    /**
     * Cetak Surat Jalan Muatan (PDF)
     */
    public function suratJalan(PengeluaranGudang $dispatch)
    {
        $dispatch->load(['armada', 'driver', 'batchStok', 'barang.satuan', 'user']);
        $dompdf = new Dompdf();
        $html = view('dispatch.surat-jalan', compact('dispatch'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"Surat-Jalan-{$dispatch->kode_dispatch}.pdf\"",
        ]);
    }
}
