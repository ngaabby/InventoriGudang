<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\JurnalKeuangan;
use App\Models\PembayaranPiutang;
use App\Models\Pembelian;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\SetoranKas;
use App\Models\SusutStok;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    /**
     * Proses 5.0 PRD: Rekonsiliasi Muatan & Setoran Kas Akhir Hari (End-of-Day Reconciliation)
     */
    public function setoranIndex()
    {
        $pendingDispatches = PengeluaranGudang::with(['armada', 'driver', 'barang', 'batchStok', 'penjualanHarians', 'pembayaranPiutangs'])
            ->where('status', 'Selesai Check-In')
            ->doesntHave('setoranKas')
            ->latest('waktu_checkin')
            ->get()
            ->map(function ($d) {
                $d->calc_tunai   = (float) $d->penjualanHarians->where('tipe_bayar', 'Tunai')->sum('subtotal');
                $d->calc_tempo   = (float) $d->penjualanHarians->where('tipe_bayar', 'Tempo')->sum('subtotal');
                $d->calc_cicilan = (float) $d->pembayaranPiutangs->sum('nominal_bayar');
                $d->calc_terjual = (float) $d->penjualanHarians->sum('berat_terjual_kg');
                return $d;
            });

        $setorans = SetoranKas::with(['dispatch.armada', 'dispatch.barang', 'driver', 'verifier'])
            ->latest('tanggal_setoran')->latest('id')->get();

        $summary = [
            'pending_count'  => $pendingDispatches->count(),
            'total_fisik'    => $setorans->sum('total_uang_fisik'),
            'total_opex'     => $setorans->sum('total_biaya_opex'),
            'total_selisih'  => $setorans->sum('selisih'),
        ];

        return view('finance.setoran-kas', compact('pendingDispatches', 'setorans', 'summary'));
    }

    public function storeSetoran(Request $request)
    {
        $validated = $request->validate([
            'pengeluaran_gudang_id' => 'required|exists:pengeluaran_gudangs,id|unique:setoran_kas,pengeluaran_gudang_id',
            'biaya_bbm'             => 'nullable|numeric|min:0',
            'biaya_retribusi'       => 'nullable|numeric|min:0',
            'biaya_uang_makan'      => 'nullable|numeric|min:0',
            'biaya_timbang_jalan'   => 'nullable|numeric|min:0',
            'biaya_opex_lain'       => 'nullable|numeric|min:0',
            'total_uang_fisik'      => 'required|numeric|min:0',
            'catatan'               => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $dispatch = PengeluaranGudang::with(['penjualanHarians', 'pembayaranPiutangs'])
                ->lockForUpdate()
                ->findOrFail($validated['pengeluaran_gudang_id']);

            $tunai   = round((float) $dispatch->penjualanHarians->where('tipe_bayar', 'Tunai')->sum('subtotal'), 2);
            $tempo   = round((float) $dispatch->penjualanHarians->where('tipe_bayar', 'Tempo')->sum('subtotal'), 2);
            $cicilan = round((float) $dispatch->pembayaranPiutangs->sum('nominal_bayar'), 2);

            $bbm      = round((float) ($validated['biaya_bbm'] ?? 0), 2);
            $retrib   = round((float) ($validated['biaya_retribusi'] ?? 0), 2);
            $makan    = round((float) ($validated['biaya_uang_makan'] ?? 0), 2);
            $timbang  = round((float) ($validated['biaya_timbang_jalan'] ?? 0), 2);
            $lain     = round((float) ($validated['biaya_opex_lain'] ?? 0), 2);
            $totOpex  = round($bbm + $retrib + $makan + $timbang + $lain, 2);

            // Formula Ketat PRD: Selisih Kas = Total_Uang_Fisik - (Penjualan_Tunai + Cicilan_Piutang - Biaya_OpEx)
            $ekspektasi = round(($tunai + $cicilan) - $totOpex, 2);
            $uangFisik  = round((float) $validated['total_uang_fisik'], 2);
            $selisih    = round($uangFisik - $ekspektasi, 2);
            $statusVer  = abs($selisih) < 1 ? 'Valid' : 'Selisih';

            $setoran = SetoranKas::create([
                'kode_setoran'          => SetoranKas::generateKode(),
                'pengeluaran_gudang_id' => $dispatch->id,
                'driver_id'             => $dispatch->driver_id,
                'tanggal_setoran'       => now(),
                'total_penjualan_tunai' => $tunai,
                'total_penjualan_tempo' => $tempo,
                'total_cicilan_piutang' => $cicilan,
                'biaya_bbm'             => $bbm,
                'biaya_retribusi'       => $retrib,
                'biaya_uang_makan'      => $makan,
                'biaya_timbang_jalan'   => $timbang,
                'biaya_opex_lain'       => $lain,
                'total_biaya_opex'      => $totOpex,
                'ekspektasi_setoran'    => $ekspektasi,
                'total_uang_fisik'      => $uangFisik,
                'selisih'               => $selisih,
                'status_verifikasi'     => $statusVer,
                'catatan'               => $validated['catatan'] ?? null,
                'verified_by'           => auth()->id(),
            ]);

            $dispatch->update(['status' => 'Direkonsiliasi']);

            // Otomatis catat ke JurnalKeuangan
            if ($tunai > 0) {
                JurnalKeuangan::record('Masuk', 'Penjualan Tunai', $tunai, "Setoran penjualan tunai ({$dispatch->kode_dispatch})", $setoran->kode_setoran, $setoran->id);
            }
            if ($cicilan > 0) {
                JurnalKeuangan::record('Masuk', 'Cicilan Piutang', $cicilan, "Setoran cicilan piutang lapangan ({$dispatch->kode_dispatch})", $setoran->kode_setoran, $setoran->id);
            }
            if ($totOpex > 0) {
                JurnalKeuangan::record('Keluar', 'Biaya Operasional (OpEx)', $totOpex, "OpEx Lapangan (BBM, Retribusi, Makan, Timbang) {$dispatch->kode_dispatch}", $setoran->kode_setoran, $setoran->id);
            }
            if ($selisih < -0.5) {
                JurnalKeuangan::record('Keluar', 'Selisih Kas', abs($selisih), "Selisih kurang setoran kas {$dispatch->driver?->name} ({$setoran->kode_setoran})", $setoran->kode_setoran, $setoran->id);
            } elseif ($selisih > 0.5) {
                JurnalKeuangan::record('Masuk', 'Selisih Kas', $selisih, "Selisih lebih setoran kas {$dispatch->driver?->name} ({$setoran->kode_setoran})", $setoran->kode_setoran, $setoran->id);
            }
        });

        return redirect()->route('setoran-kas.index')->with('success', 'Rekonsiliasi Setoran Kas berhasil diverifikasi & diposting ke Jurnal Keuangan!');
    }

    /**
     * Jurnal Keuangan & Pencatatan OpEx Manual
     */
    public function jurnalIndex(Request $request)
    {
        $query = JurnalKeuangan::with('user')->latest('tanggal')->latest('id');
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $jurnals = $query->get();
        $totalMasuk  = $jurnals->where('kategori', 'Masuk')->sum('nominal');
        $totalKeluar = $jurnals->where('kategori', 'Keluar')->sum('nominal');
        $saldoBersih = $totalMasuk - $totalKeluar;

        return view('finance.jurnal', compact('jurnals', 'totalMasuk', 'totalKeluar', 'saldoBersih'));
    }

    public function storeJurnal(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'kategori'   => 'required|in:Masuk,Keluar',
            'jenis_akun' => 'required|string|max:60',
            'nominal'    => 'required|numeric|min:1',
            'keterangan' => 'required|string|max:500',
        ]);

        JurnalKeuangan::record(
            $validated['kategori'],
            $validated['jenis_akun'],
            (float) $validated['nominal'],
            $validated['keterangan'],
            'MANUAL',
            null,
            auth()->id(),
            $validated['tanggal']
        );

        return redirect()->route('jurnal-keuangan.index')->with('success', 'Entri Jurnal Keuangan berhasil disimpan!');
    }

    /**
     * Buku Pembantu Hutang Supplier & Piutang Pelanggan (Kasbon)
     */
    public function hutangPiutang()
    {
        $hutangSuppliers = Pembelian::with(['supplier', 'barang'])
            ->where('status_lunas', 'Belum Lunas')
            ->latest('tanggal_pembelian')
            ->get();

        $piutangCustomers = Customer::orderByDesc('saldo_piutang')->get();
        $riwayatCicilan   = PembayaranPiutang::with(['customer', 'user'])->latest('tanggal_bayar')->take(30)->get();

        $totalHutang  = $hutangSuppliers->sum(fn($p) => $p->sisa_hutang);
        $totalPiutang = $piutangCustomers->sum('saldo_piutang');

        return view('finance.hutang-piutang', compact('hutangSuppliers', 'piutangCustomers', 'riwayatCicilan', 'totalHutang', 'totalPiutang'));
    }

    /**
     * Laporan Laba Rugi Real-Time & Analisis Margin Komoditas (PRD Formula)
     */
    public function labaRugi(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());
        $data   = $this->computeProfitLoss($dari, $sampai);

        return view('finance.laba-rugi', array_merge($data, compact('dari', 'sampai')));
    }

    public function printLabaRugi(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());
        $data   = $this->computeProfitLoss($dari, $sampai);

        $dompdf = new Dompdf();
        $html = view('finance.print-laba-rugi', array_merge($data, compact('dari', 'sampai')))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"Laporan-Laba-Rugi-{$dari}-sd-{$sampai}.pdf\"",
        ]);
    }

    public function computeProfitLoss(string $dari, string $sampai): array
    {
        $sales = PenjualanHarian::with(['dispatch.batchStok', 'dispatch.barang'])
            ->whereDate('tanggal_transaksi', '>=', $dari)
            ->whereDate('tanggal_transaksi', '<=', $sampai)
            ->get();

        $pendapatanPenjualan = round((float) $sales->sum('subtotal'), 2);
        $pendapatanTunai     = round((float) $sales->where('tipe_bayar', 'Tunai')->sum('subtotal'), 2);
        $pendapatanTempo     = round((float) $sales->where('tipe_bayar', 'Tempo')->sum('subtotal'), 2);

        $hppPembelian = 0.0;
        $marginPerKomoditas = [];

        foreach ($sales as $sale) {
            $barang    = $sale->dispatch?->barang;
            $barangId  = $barang?->id ?? 0;
            $barangNm  = $barang?->nama_barang ?? 'Lainnya';
            $hppPerKg  = (float) ($sale->dispatch?->batchStok?->harga_beli_per_kg ?? 0);
            $hppTrx    = round((float) $sale->berat_terjual_kg * $hppPerKg, 2);
            $hppPembelian += $hppTrx;

            if (!isset($marginPerKomoditas[$barangId])) {
                $marginPerKomoditas[$barangId] = [
                    'nama'       => $barangNm,
                    'kg_terjual' => 0,
                    'pendapatan' => 0,
                    'hpp'        => 0,
                    'susut'      => 0,
                ];
            }
            $marginPerKomoditas[$barangId]['kg_terjual'] += (float) $sale->berat_terjual_kg;
            $marginPerKomoditas[$barangId]['pendapatan'] += (float) $sale->subtotal;
            $marginPerKomoditas[$barangId]['hpp']        += $hppTrx;
        }

        // Susut Gudang & Waste
        $susuts = SusutStok::with('batchStok.barang')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->get();
        $nilaiSusutGudang = round((float) $susuts->sum('nilai_kerugian_hpp'), 2);

        foreach ($susuts as $su) {
            $bId = $su->batchStok?->barang_id ?? 0;
            if (isset($marginPerKomoditas[$bId])) {
                $marginPerKomoditas[$bId]['susut'] += (float) $su->nilai_kerugian_hpp;
            }
        }

        // Susut Jalan
        $dispatches = PengeluaranGudang::with('batchStok')
            ->whereDate('tgl_muat', '>=', $dari)
            ->whereDate('tgl_muat', '<=', $sampai)
            ->where('susut_jalan_kg', '>', 0)
            ->get();
        $nilaiSusutJalan = 0.0;
        foreach ($dispatches as $d) {
            $loss = round((float) $d->susut_jalan_kg * (float) ($d->batchStok?->harga_beli_per_kg ?? 0), 2);
            $nilaiSusutJalan += $loss;
            if (isset($marginPerKomoditas[$d->barang_id])) {
                $marginPerKomoditas[$d->barang_id]['susut'] += $loss;
            }
        }

        $totalNilaiSusut = round($nilaiSusutGudang + $nilaiSusutJalan, 2);

        // Formula PRD: Laba Kotor = Pendapatan Penjualan - (HPP Pembelian + Nilai Susut Gudang/Jalan)
        $labaKotor = round($pendapatanPenjualan - ($hppPembelian + $totalNilaiSusut), 2);

        // Biaya Operasional (OpEx Lapangan + Beban Gaji + Selisih Kas Kurang + OpEx Manual)
        $opexJurnals = JurnalKeuangan::where('kategori', 'Keluar')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->whereIn('jenis_akun', ['Biaya Operasional (OpEx)', 'Beban Gaji (Payroll)', 'Selisih Kas', 'Lainnya'])
            ->get();

        $opexLapangan = round((float) $opexJurnals->where('jenis_akun', 'Biaya Operasional (OpEx)')->sum('nominal'), 2);
        $bebanGaji    = round((float) $opexJurnals->where('jenis_akun', 'Beban Gaji (Payroll)')->sum('nominal'), 2);
        $opexLain     = round((float) $opexJurnals->whereIn('jenis_akun', ['Selisih Kas', 'Lainnya'])->sum('nominal'), 2);
        $totalOpex    = round($opexLapangan + $bebanGaji + $opexLain, 2);

        // Formula PRD: Laba Bersih = Laba Kotor - Total Biaya Operasional (OpEx)
        $labaBersih = round($labaKotor - $totalOpex, 2);

        foreach ($marginPerKomoditas as &$row) {
            $row['laba_kotor'] = round($row['pendapatan'] - ($row['hpp'] + $row['susut']), 2);
            $row['margin_pct'] = $row['pendapatan'] > 0 ? round(($row['laba_kotor'] / $row['pendapatan']) * 100, 1) : 0;
        }

        return [
            'pendapatanPenjualan' => $pendapatanPenjualan,
            'pendapatanTunai'     => $pendapatanTunai,
            'pendapatanTempo'     => $pendapatanTempo,
            'hppPembelian'        => round($hppPembelian, 2),
            'nilaiSusutGudang'    => $nilaiSusutGudang,
            'nilaiSusutJalan'     => round($nilaiSusutJalan, 2),
            'totalNilaiSusut'     => $totalNilaiSusut,
            'labaKotor'           => $labaKotor,
            'opexLapangan'        => $opexLapangan,
            'bebanGaji'           => $bebanGaji,
            'opexLain'            => $opexLain,
            'totalOpex'           => $totalOpex,
            'labaBersih'          => $labaBersih,
            'marginPerKomoditas'  => array_values($marginPerKomoditas),
        ];
    }
}
