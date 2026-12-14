<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\JurnalKeuangan;
use App\Models\PembayaranPiutang;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanHarianController extends Controller
{
    /**
     * Back-Office Monitor Penjualan Lapangan & Piutang
     */
    public function index()
    {
        $user = auth()->user();
        $query = PenjualanHarian::with(['dispatch.barang', 'dispatch.armada', 'customer', 'driver'])
            ->latest('tanggal_transaksi')->latest('id');

        if ($user->hasRole('driver')) {
            $query->where('driver_id', $user->id);
        }

        $penjualans = $query->get();
        $summary = [
            'total_trx'    => $penjualans->count(),
            'total_kg'     => $penjualans->sum('berat_terjual_kg'),
            'total_tunai'  => $penjualans->where('tipe_bayar', 'Tunai')->sum('subtotal'),
            'total_tempo'  => $penjualans->where('tipe_bayar', 'Tempo')->sum('subtotal'),
        ];

        return view('penjualan.index', compact('penjualans', 'summary'));
    }

    /**
     * Halaman Mobile Sales PWA Offline-First (Ergonomis untuk Driver / Sales Lapangan)
     * SECURITY NFR: Tidak mengirim informasi HPP atau margin keuntungan!
     */
    public function mobileApp()
    {
        $user = auth()->user();
        $dispatchQuery = PengeluaranGudang::with(['armada', 'barang', 'penjualanHarians.customer'])
            ->whereIn('status', ['Menunggu Verifikasi', 'Berjalan'])
            ->latest('tgl_muat');

        if ($user->hasRole('driver')) {
            $dispatchQuery->where('driver_id', $user->id);
        }

        $activeDispatches = $dispatchQuery->get()->map(function ($d) {
            return [
                'id'                   => $d->id,
                'kode_dispatch'        => $d->kode_dispatch,
                'rute_wilayah'         => $d->rute_wilayah,
                'plat_nomor'           => $d->armada?->plat_nomor,
                'nama_barang'          => $d->barang?->nama_barang,
                'harga_jual_rencana'   => (float) $d->harga_jual_rencana,
                'berat_dimuat_kg'      => (float) $d->berat_dimuat_kg,
                'total_terjual_kg'     => (float) $d->total_terjual_kg,
                'sisa_muatan_kg'       => (float) $d->sisa_muatan_berjalan_kg,
                'verifikasi_driver'    => (bool) $d->verifikasi_driver,
                'status'               => $d->status,
            ];
        })->values();

        $customers = Customer::orderBy('customer')->get()->map(function ($c) {
            return [
                'id'                  => $c->id,
                'kode_pelanggan'      => $c->kode_pelanggan,
                'nama'                => $c->customer,
                'alamat'              => $c->alamat_perkampungan ?: '-',
                'limit_piutang'       => (float) $c->limit_piutang,
                'saldo_piutang'       => (float) $c->saldo_piutang,
            ];
        })->values();

        $recentSales = PenjualanHarian::with(['customer', 'dispatch.barang'])
            ->when($user->hasRole('driver'), fn($q) => $q->where('driver_id', $user->id))
            ->latest('tanggal_transaksi')
            ->take(20)
            ->get()
            ->map(function ($s) {
                return [
                    'id'              => $s->id,
                    'kode_penjualan'  => $s->kode_penjualan,
                    'tanggal'         => $s->tanggal_transaksi->format('d/m/Y H:i'),
                    'pelanggan'       => $s->customer?->customer,
                    'komoditas'       => $s->dispatch?->barang?->nama_barang,
                    'berat_kg'        => (float) $s->berat_terjual_kg,
                    'harga_per_kg'    => (float) $s->harga_jual_per_kg,
                    'subtotal'        => (float) $s->subtotal,
                    'tipe_bayar'      => $s->tipe_bayar,
                    'synced'          => true,
                ];
            })->values();

        $storeInfo = [
            'nama'   => Setting::getValue('nama_usaha', 'UD. Erick Tobing'),
            'alamat' => Setting::getValue('alamat_usaha', 'Jl. Pasar Induk Lau Cih No. 18, Medan'),
            'telp'   => Setting::getValue('no_telp_usaha', '0812-6000-8899'),
        ];

        return view('mobile-sales.index', compact('activeDispatches', 'customers', 'recentSales', 'storeInfo'));
    }

    /**
     * API Endpoint: Bootstrap data terbaru untuk IndexedDB Mobile PWA (tanpa HPP/Margin!)
     */
    public function bootstrapData()
    {
        $user = auth()->user();
        $dispatches = PengeluaranGudang::with(['armada', 'barang'])
            ->whereIn('status', ['Menunggu Verifikasi', 'Berjalan'])
            ->when($user->hasRole('driver'), fn($q) => $q->where('driver_id', $user->id))
            ->latest('tgl_muat')
            ->get()
            ->map(fn($d) => [
                'id'                 => $d->id,
                'kode_dispatch'      => $d->kode_dispatch,
                'rute_wilayah'       => $d->rute_wilayah,
                'plat_nomor'         => $d->armada?->plat_nomor,
                'nama_barang'        => $d->barang?->nama_barang,
                'harga_jual_rencana' => (float) $d->harga_jual_rencana,
                'berat_dimuat_kg'    => (float) $d->berat_dimuat_kg,
                'total_terjual_kg'   => (float) $d->total_terjual_kg,
                'sisa_muatan_kg'     => (float) $d->sisa_muatan_berjalan_kg,
                'verifikasi_driver'  => (bool) $d->verifikasi_driver,
                'status'             => $d->status,
            ])->values();

        $customers = Customer::orderBy('customer')->get()->map(fn($c) => [
            'id'             => $c->id,
            'kode_pelanggan' => $c->kode_pelanggan,
            'nama'           => $c->customer,
            'alamat'         => $c->alamat_perkampungan ?: '-',
            'limit_piutang'  => (float) $c->limit_piutang,
            'saldo_piutang'  => (float) $c->saldo_piutang,
        ])->values();

        return response()->json([
            'success'    => true,
            'dispatches' => $dispatches,
            'customers'  => $customers,
        ]);
    }

    /**
     * API Endpoint: Sinkronisasi Offline-First (Idempotent via client_uuid, ACID transaction)
     * Memproses penjualan lapangan + cicilan piutang dengan validasi State Event limit kredit!
     */
    public function syncOffline(Request $request)
    {
        $validated = $request->validate([
            'sales'                         => 'nullable|array',
            'sales.*.client_uuid'           => 'required|string|max:64',
            'sales.*.pengeluaran_gudang_id' => 'required|exists:pengeluaran_gudangs,id',
            'sales.*.customer_id'           => 'required|exists:customers,id',
            'sales.*.berat_terjual_kg'      => 'required|numeric|min:0.01',
            'sales.*.harga_jual_per_kg'     => 'required|numeric|min:1',
            'sales.*.tipe_bayar'            => 'required|in:Tunai,Tempo',
            'sales.*.tanggal_transaksi'     => 'nullable|date',
            'sales.*.synced_from_offline'   => 'nullable|boolean',
            'sales.*.catatan'               => 'nullable|string|max:300',

            'cicilans'                         => 'nullable|array',
            'cicilans.*.client_uuid'           => 'required|string|max:64',
            'cicilans.*.customer_id'           => 'required|exists:customers,id',
            'cicilans.*.pengeluaran_gudang_id' => 'nullable|exists:pengeluaran_gudangs,id',
            'cicilans.*.nominal_bayar'         => 'required|numeric|min:1',
            'cicilans.*.tanggal_bayar'         => 'nullable|date',
            'cicilans.*.keterangan'            => 'nullable|string|max:300',
        ]);

        $syncedSales    = [];
        $rejectedSales  = [];
        $syncedCicilans = [];

        foreach ($validated['sales'] ?? [] as $item) {
            // Idempotency check: prevent duplicate sync conflict!
            $existing = PenjualanHarian::where('client_uuid', $item['client_uuid'])->first();
            if ($existing) {
                $syncedSales[] = [
                    'client_uuid'    => $item['client_uuid'],
                    'kode_penjualan' => $existing->kode_penjualan,
                    'status'         => 'already_synced',
                ];
                continue;
            }

            try {
                $created = DB::transaction(function () use ($item) {
                    $dispatch = PengeluaranGudang::lockForUpdate()->findOrFail($item['pengeluaran_gudang_id']);
                    $customer = Customer::lockForUpdate()->findOrFail($item['customer_id']);

                    $berat    = round((float) $item['berat_terjual_kg'], 2);
                    $harga    = round((float) $item['harga_jual_per_kg'], 2);
                    $subtotal = round($berat * $harga, 2);

                    // Validasi sisa muatan pada armada
                    $sisaMuatan = $dispatch->sisa_muatan_berjalan_kg;
                    if ($berat > $sisaMuatan + 0.01) {
                        throw new \RuntimeException("Berat terjual ({$berat} kg) melebihi sisa muatan armada ({$sisaMuatan} kg).");
                    }

                    // STATE EVENT 2 PRD: Pemblokiran transaksi tempo jika saldo piutang >= limit kredit
                    if ($item['tipe_bayar'] === 'Tempo') {
                        if ($customer->isOverCreditLimit($subtotal)) {
                            $sisaLimit = max(0, (float) $customer->limit_piutang - (float) $customer->saldo_piutang);
                            throw new \RuntimeException(
                                "BLOKIR LIMIT KREDIT: Piutang {$customer->customer} (Rp "
                                . number_format($customer->saldo_piutang, 0, ',', '.')
                                . ") mencapai/melebihi limit (Rp "
                                . number_format($customer->limit_piutang, 0, ',', '.')
                                . ", sisa limit Rp " . number_format($sisaLimit, 0, ',', '.') . ")."
                            );
                        }
                        $customer->saldo_piutang = round((float) $customer->saldo_piutang + $subtotal, 2);
                        $customer->save();
                    }

                    $tgl = $item['tanggal_transaksi'] ?? now();
                    return PenjualanHarian::create([
                        'kode_penjualan'        => PenjualanHarian::generateKode($tgl),
                        'client_uuid'           => $item['client_uuid'],
                        'pengeluaran_gudang_id' => $dispatch->id,
                        'customer_id'           => $customer->id,
                        'driver_id'             => $dispatch->driver_id ?? auth()->id(),
                        'tanggal_transaksi'     => $tgl,
                        'berat_terjual_kg'      => $berat,
                        'harga_jual_per_kg'     => $harga,
                        'subtotal'              => $subtotal,
                        'tipe_bayar'            => $item['tipe_bayar'],
                        'synced_from_offline'   => (bool) ($item['synced_from_offline'] ?? false),
                        'catatan'               => $item['catatan'] ?? null,
                    ]);
                });

                $syncedSales[] = [
                    'client_uuid'    => $item['client_uuid'],
                    'kode_penjualan' => $created->kode_penjualan,
                    'subtotal'       => (float) $created->subtotal,
                    'status'         => 'synced',
                ];
            } catch (\Throwable $e) {
                $rejectedSales[] = [
                    'client_uuid' => $item['client_uuid'],
                    'reason'      => $e->getMessage(),
                ];
            }
        }

        foreach ($validated['cicilans'] ?? [] as $cic) {
            $existing = PembayaranPiutang::where('client_uuid', $cic['client_uuid'])->first();
            if ($existing) {
                $syncedCicilans[] = ['client_uuid' => $cic['client_uuid'], 'kode_pembayaran' => $existing->kode_pembayaran];
                continue;
            }

            $createdCic = DB::transaction(function () use ($cic) {
                $customer = Customer::lockForUpdate()->findOrFail($cic['customer_id']);
                $nominal  = min((float) $customer->saldo_piutang, round((float) $cic['nominal_bayar'], 2));
                if ($nominal <= 0) {
                    $nominal = round((float) $cic['nominal_bayar'], 2);
                }

                $customer->saldo_piutang = max(0, round((float) $customer->saldo_piutang - $nominal, 2));
                $customer->save();

                $tgl = $cic['tanggal_bayar'] ?? now();
                $payment = PembayaranPiutang::create([
                    'kode_pembayaran'       => PembayaranPiutang::generateKode($tgl),
                    'client_uuid'           => $cic['client_uuid'],
                    'customer_id'           => $customer->id,
                    'pengeluaran_gudang_id' => $cic['pengeluaran_gudang_id'] ?? null,
                    'driver_id'             => auth()->id(),
                    'tanggal_bayar'         => $tgl,
                    'nominal_bayar'         => $nominal,
                    'keterangan'            => $cic['keterangan'] ?? 'Pembayaran cicilan kasbon di lapangan',
                    'user_id'               => auth()->id(),
                ]);

                // If not attached to an active dispatch (direct office payment), immediately post to JurnalKeuangan
                if (empty($cic['pengeluaran_gudang_id'])) {
                    JurnalKeuangan::record(
                        'Masuk',
                        'Cicilan Piutang',
                        $nominal,
                        "Pelunasan cicilan kasbon {$customer->customer} ({$payment->kode_pembayaran})",
                        $payment->kode_pembayaran
                    );
                }
                return $payment;
            });

            $syncedCicilans[] = [
                'client_uuid'     => $cic['client_uuid'],
                'kode_pembayaran' => $createdCic->kode_pembayaran,
            ];
        }

        return response()->json([
            'success'         => count($rejectedSales) === 0,
            'synced_sales'    => $syncedSales,
            'rejected_sales'  => $rejectedSales,
            'synced_cicilans' => $syncedCicilans,
        ], count($rejectedSales) > 0 && count($syncedSales) === 0 ? 422 : 200);
    }

    /**
     * Pelunasan Cicilan Piutang langsung dari Back-Office (Finance / Owner)
     */
    public function bayarCicilan(Request $request, Customer $customer)
    {
        $max = (float) $customer->saldo_piutang;
        $validated = $request->validate([
            'nominal_bayar' => "required|numeric|min:1|max:{$max}",
            'keterangan'    => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($customer, $validated) {
            $nominal = round((float) $validated['nominal_bayar'], 2);
            $customer->saldo_piutang = max(0, round((float) $customer->saldo_piutang - $nominal, 2));
            $customer->save();

            $payment = PembayaranPiutang::create([
                'kode_pembayaran' => PembayaranPiutang::generateKode(),
                'customer_id'     => $customer->id,
                'tanggal_bayar'   => now(),
                'nominal_bayar'   => $nominal,
                'keterangan'      => ($validated['keterangan'] ?? null) ?: 'Pelunasan kasbon di kasir kantor',
                'user_id'         => auth()->id(),
            ]);

            JurnalKeuangan::record(
                'Masuk',
                'Cicilan Piutang',
                $nominal,
                "Cicilan piutang {$customer->customer} ({$payment->kode_pembayaran})",
                $payment->kode_pembayaran
            );
        });

        return back()->with('success', "Cicilan kasbon {$customer->customer} berhasil dicatat & masuk Jurnal Keuangan!");
    }
}
