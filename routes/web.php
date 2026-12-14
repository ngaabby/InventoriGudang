<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BatchStokController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\HrmController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\LaporanBarangKeluarController;
use App\Http\Controllers\LaporanBarangMasukController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PengeluaranGudangController;
use App\Http\Controllers\PenjualanHarianController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UbahPasswordController;

Route::middleware('auth')->group(function () {

    // All authenticated roles: Dashboard & Ubah Password
    Route::get('/', [DashboardController::class, 'index']);
    Route::resource('/dashboard', DashboardController::class)->only(['index']);
    Route::get('/ubah-password', [UbahPasswordController::class, 'index']);
    Route::post('/ubah-password', [UbahPasswordController::class, 'changePassword']);

    // ==================== OWNER / SUPERADMIN ONLY ====================
    Route::group(['middleware' => 'checkRole:superadmin'], function () {
        Route::get('/data-pengguna/get-data', [ManajemenUserController::class, 'getDataPengguna']);
        Route::get('/api/role/', [ManajemenUserController::class, 'getRole']);
        Route::resource('/data-pengguna', ManajemenUserController::class);

        Route::get('/hak-akses/get-data', [HakAksesController::class, 'getDataRole']);
        Route::resource('/hak-akses', HakAksesController::class);

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/backup', [SettingController::class, 'runBackup'])->name('settings.backup');
    });

    // ==================== AUDIT TRAIL ====================
    Route::group(['middleware' => 'checkRole:superadmin,kepala gudang'], function () {
        Route::resource('/aktivitas-user', ActivityLogController::class);
    });

    // ==================== MODUL 1: PURCHASING (PENGADAAN) ====================
    Route::group(['middleware' => 'checkRole:superadmin,purchasing,admin gudang,finance'], function () {
        Route::post('/pembelian/{pembelian}/bayar-hutang', [PembelianController::class, 'bayarHutang'])->name('pembelian.bayar-hutang');
    });

    Route::group(['middleware' => 'checkRole:superadmin,purchasing,admin gudang'], function () {
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian/{pembelian}/print', [PembelianController::class, 'print'])->name('pembelian.print');

        Route::get('/supplier/get-data', [SupplierController::class, 'getDataSupplier']);
        Route::resource('/supplier', SupplierController::class);
    });

    // ==================== MODUL 2: WAREHOUSE & BATCH FIFO ====================
    Route::group(['middleware' => 'checkRole:superadmin,warehouse,admin gudang,kepala gudang'], function () {
        Route::get('/batch-stok', [BatchStokController::class, 'index'])->name('batch-stok.index');
        Route::post('/batch-stok/{batchStok}/susut', [BatchStokController::class, 'catatSusut'])->name('batch-stok.susut');
        Route::post('/batch-stok/{batchStok}/opname', [BatchStokController::class, 'stockOpname'])->name('batch-stok.opname');

        Route::get('/laporan-stok/get-data', [LaporanStokController::class, 'getData']);
        Route::get('/laporan-stok/print-stok', [LaporanStokController::class, 'printStok']);
        Route::get('/api/satuan/', [LaporanStokController::class, 'getSatuan']);
        Route::resource('/laporan-stok', LaporanStokController::class);

        Route::get('/laporan-barang-masuk/get-data', [LaporanBarangMasukController::class, 'getData']);
        Route::get('/laporan-barang-masuk/print-barang-masuk', [LaporanBarangMasukController::class, 'printBarangMasuk']);
        Route::get('/api/supplier/', [LaporanBarangMasukController::class, 'getSupplier']);
        Route::resource('/laporan-barang-masuk', LaporanBarangMasukController::class);

        Route::get('/laporan-barang-keluar/get-data', [LaporanBarangKeluarController::class, 'getData']);
        Route::get('/laporan-barang-keluar/print-barang-keluar', [LaporanBarangKeluarController::class, 'printBarangKeluar']);
        Route::get('/api/customer/', [LaporanBarangKeluarController::class, 'getCustomer']);
        Route::resource('/laporan-barang-keluar', LaporanBarangKeluarController::class);
    });

    Route::group(['middleware' => 'checkRole:superadmin,warehouse,admin gudang'], function () {
        Route::get('/barang/get-data', [BarangController::class, 'getDataBarang']);
        Route::resource('/barang', BarangController::class);

        Route::get('/jenis-barang/get-data', [JenisController::class, 'getDataJenisBarang']);
        Route::resource('/jenis-barang', JenisController::class);

        Route::get('/satuan-barang/get-data', [SatuanController::class, 'getDataSatuanBarang']);
        Route::resource('/satuan-barang', SatuanController::class);

        // Legacy barang-masuk & barang-keluar preserved for compatibility
        Route::get('/api/barang-masuk/', [BarangMasukController::class, 'getAutoCompleteData']);
        Route::get('/barang-masuk/get-data', [BarangMasukController::class, 'getDataBarangMasuk']);
        Route::resource('/barang-masuk', BarangMasukController::class);

        Route::get('/api/barang-keluar/', [BarangKeluarController::class, 'getAutoCompleteData']);
        Route::get('/barang-keluar/get-data', [BarangKeluarController::class, 'getDataBarangKeluar']);
        Route::resource('/barang-keluar', BarangKeluarController::class);
    });

    // ==================== MODUL 3: LOGISTICS, FLEET & HANDOVER ====================
    Route::group(['middleware' => 'checkRole:superadmin,warehouse,hr,admin gudang'], function () {
        Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
        Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
        Route::put('/armada/{armada}', [ArmadaController::class, 'update'])->name('armada.update');
        Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])->name('armada.destroy');
    });

    Route::group(['middleware' => 'checkRole:superadmin,warehouse,driver,admin gudang,finance'], function () {
        Route::get('/dispatch', [PengeluaranGudangController::class, 'index'])->name('dispatch.index');
        Route::post('/dispatch/{dispatch}/verifikasi', [PengeluaranGudangController::class, 'verifikasiDriver'])->name('dispatch.verifikasi');
        Route::get('/dispatch/{dispatch}/surat-jalan', [PengeluaranGudangController::class, 'suratJalan'])->name('dispatch.surat-jalan');
    });

    Route::group(['middleware' => 'checkRole:superadmin,warehouse,admin gudang'], function () {
        Route::post('/dispatch', [PengeluaranGudangController::class, 'store'])->name('dispatch.store');
        Route::post('/dispatch/{dispatch}/check-in', [PengeluaranGudangController::class, 'checkInSore'])->name('dispatch.checkin');
    });

    // ==================== MODUL 4: SALES & MOBILE PWA OFFLINE-FIRST ====================
    Route::group(['middleware' => 'checkRole:superadmin,driver,finance,warehouse'], function () {
        Route::get('/penjualan', [PenjualanHarianController::class, 'index'])->name('penjualan.index');
    });

    Route::group(['middleware' => 'checkRole:superadmin,driver'], function () {
        Route::get('/mobile-sales', [PenjualanHarianController::class, 'mobileApp'])->name('mobile-sales.index');
        Route::get('/api/mobile/bootstrap', [PenjualanHarianController::class, 'bootstrapData'])->name('mobile-sales.bootstrap');
        Route::post('/api/mobile/sync', [PenjualanHarianController::class, 'syncOffline'])->name('mobile-sales.sync');
    });

    Route::group(['middleware' => 'checkRole:superadmin,finance,warehouse,admin gudang'], function () {
        Route::get('/customer/get-data', [CustomerController::class, 'getDataCustomer']);
        Route::resource('/customer', CustomerController::class);
    });

    // ==================== MODUL 5: FINANCE & ACCOUNTING ====================
    Route::group(['middleware' => 'checkRole:superadmin,finance'], function () {
        Route::get('/setoran-kas', [FinanceController::class, 'setoranIndex'])->name('setoran-kas.index');
        Route::post('/setoran-kas', [FinanceController::class, 'storeSetoran'])->name('setoran-kas.store');

        Route::get('/jurnal-keuangan', [FinanceController::class, 'jurnalIndex'])->name('jurnal-keuangan.index');
        Route::post('/jurnal-keuangan', [FinanceController::class, 'storeJurnal'])->name('jurnal-keuangan.store');

        Route::get('/hutang-piutang', [FinanceController::class, 'hutangPiutang'])->name('hutang-piutang.index');
        Route::post('/piutang/{customer}/bayar', [PenjualanHarianController::class, 'bayarCicilan'])->name('piutang.bayar');
    });

    Route::group(['middleware' => 'checkRole:superadmin,finance,kepala gudang'], function () {
        Route::get('/laporan-laba-rugi', [FinanceController::class, 'labaRugi'])->name('laporan-laba-rugi.index');
        Route::get('/laporan-laba-rugi/print', [FinanceController::class, 'printLabaRugi'])->name('laporan-laba-rugi.print');
    });

    // ==================== MODUL 6: HRM & PAYROLL ====================
    Route::group(['middleware' => 'checkRole:superadmin,hr'], function () {
        Route::get('/hrm/pegawai', [HrmController::class, 'pegawaiIndex'])->name('hrm.pegawai');
        Route::post('/hrm/pegawai', [HrmController::class, 'storePegawai'])->name('hrm.pegawai.store');
        Route::put('/hrm/pegawai/{user}', [HrmController::class, 'updatePegawai'])->name('hrm.pegawai.update');

        Route::get('/hrm/presensi', [HrmController::class, 'presensiIndex'])->name('hrm.presensi');
        Route::post('/hrm/presensi', [HrmController::class, 'storePresensi'])->name('hrm.presensi.store');

        Route::get('/hrm/payroll', [HrmController::class, 'payrollIndex'])->name('hrm.payroll');
        Route::post('/hrm/payroll/generate', [HrmController::class, 'generatePayroll'])->name('hrm.payroll.generate');
        Route::post('/hrm/payroll/{payroll}/bayar', [HrmController::class, 'bayarPayroll'])->name('hrm.payroll.bayar');
        Route::get('/hrm/payroll/{payroll}/slip', [HrmController::class, 'slipGajiPdf'])->name('hrm.payroll.slip');
    });
});

require __DIR__.'/auth.php';
