<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Barang;
use App\Models\BatchStok;
use App\Models\Customer;
use App\Models\Pembelian;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\Presensi;
use App\Models\SetoranKas;
use App\Models\Setting;
use App\Models\SusutStok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user?->role?->role ?? 'driver';
        $batasHari = (int) Setting::getValue('batas_umur_batch_hari', 5);

        // Role Driver / Sales Lapangan: STRICT SECURITY NFR (No HPP, No Laba, No Margin!)
        if ($role === 'driver') {
            $myDispatches = PengeluaranGudang::with(['armada', 'barang', 'penjualanHarians'])
                ->where('driver_id', $user->id)
                ->latest('tgl_muat')->take(5)->get();

            $mySalesToday = PenjualanHarian::with(['customer', 'dispatch.barang'])
                ->where('driver_id', $user->id)
                ->whereDate('tanggal_transaksi', today())
                ->latest('tanggal_transaksi')->get();

            return view('dashboard-driver', compact('myDispatches', 'mySalesToday'));
        }

        // Executive & Operational Dashboard for Owner, Purchasing, Warehouse, Finance, HR, Kepala/Admin Gudang
        $startMonth = now()->startOfMonth()->toDateString();
        $today      = now()->toDateString();

        $financeCtrl = new FinanceController();
        $pl = $financeCtrl->computeProfitLoss($startMonth, $today);

        $activeBatches = BatchStok::with('barang')->where('sisa_berat_kg', '>', 0)->orderBy('tgl_masuk', 'asc')->get();
        $warningBatches = $activeBatches->filter(fn($b) => $b->is_warning_susut);
        $blockedCustomers = Customer::where('limit_piutang', '>', 0)
            ->whereColumn('saldo_piutang', '>=', 'limit_piutang')
            ->get();

        $barangMinimum = Barang::whereColumn('stok', '<=', 'stok_minimum')->get();
        $pendingSetoranCount = PengeluaranGudang::where('status', 'Selesai Check-In')->doesntHave('setoranKas')->count();
        $armadaBeroperasi = Armada::where('status', 'Beroperasi')->count();
        $totalArmada = Armada::count();
        $totalPiutang = Customer::sum('saldo_piutang');
        $totalHutang = Pembelian::where('status_lunas', 'Belum Lunas')->get()->sum(fn($p) => $p->sisa_hutang);
        $presensiHariIni = Presensi::whereDate('tanggal', $today)->where('status', 'Hadir')->count();
        $totalPegawaiAktif = User::where('status_aktif', true)->count();

        // Chart data: last 7 days Pembelian vs Penjualan (Rp)
        $chartLabels = [];
        $chartPenjualan = [];
        $chartPembelian = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $chartLabels[] = $d->format('d M');
            $chartPenjualan[] = (float) PenjualanHarian::whereDate('tanggal_transaksi', $d->toDateString())->sum('subtotal');
            $chartPembelian[] = (float) Pembelian::whereDate('tanggal_pembelian', $d->toDateString())->sum('total_bayar');
        }

        $recentDispatches = PengeluaranGudang::with(['armada', 'driver', 'barang'])
            ->latest('tgl_muat')->take(5)->get();

        return view('dashboard', [
            'role'                => $role,
            'pl'                  => $pl,
            'batasHari'           => $batasHari,
            'activeBatchCount'    => $activeBatches->count(),
            'totalStokKg'         => $activeBatches->sum('sisa_berat_kg'),
            'warningBatches'      => $warningBatches,
            'blockedCustomers'    => $blockedCustomers,
            'barangMinimum'       => $barangMinimum,
            'pendingSetoranCount' => $pendingSetoranCount,
            'armadaBeroperasi'    => $armadaBeroperasi,
            'totalArmada'         => $totalArmada,
            'totalPiutang'        => $totalPiutang,
            'totalHutang'         => $totalHutang,
            'presensiHariIni'     => $presensiHariIni,
            'totalPegawaiAktif'   => $totalPegawaiAktif,
            'chartLabels'         => $chartLabels,
            'chartPenjualan'      => $chartPenjualan,
            'chartPembelian'      => $chartPembelian,
            'recentDispatches'    => $recentDispatches,
            'canSeeFinance'       => in_array($role, ['superadmin', 'finance', 'kepala gudang']),
        ]);
    }
}
