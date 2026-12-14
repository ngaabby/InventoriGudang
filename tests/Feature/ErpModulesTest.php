<?php

namespace Tests\Feature;

use App\Models\Armada;
use App\Models\Barang;
use App\Models\BatchStok;
use App\Models\Customer;
use App\Models\JurnalKeuangan;
use App\Models\Payroll;
use App\Models\Pembelian;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\SetoranKas;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ErpModulesTest extends TestCase
{
    use DatabaseTransactions;

    protected function getUserByEmail(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_all_6_roles_can_access_dashboard_and_rbac_is_enforced(): void
    {
        $owner      = $this->getUserByEmail('superadmin@gmail.com');
        $purchasing = $this->getUserByEmail('purchasing@gmail.com');
        $warehouse  = $this->getUserByEmail('warehouse@gmail.com');
        $driver     = $this->getUserByEmail('driver@gmail.com');
        $finance    = $this->getUserByEmail('finance@gmail.com');
        $hr         = $this->getUserByEmail('hr@gmail.com');

        // All roles can access dashboard
        foreach ([$owner, $purchasing, $warehouse, $driver, $finance, $hr] as $u) {
            $this->actingAs($u)->get('/')->assertStatus(200);
        }

        // Security NFR: Driver MUST NOT access Finance P&L, Purchasing, Settings, or HRM
        $this->actingAs($driver)->get('/laporan-laba-rugi')->assertStatus(403);
        $this->actingAs($driver)->get('/pembelian')->assertStatus(403);
        $this->actingAs($driver)->get('/settings')->assertStatus(403);
        $this->actingAs($driver)->get('/hrm/payroll')->assertStatus(403);

        // Driver CAN access Mobile Sales PWA & Bootstrap API (and response has NO HPP/harga_beli!)
        $this->actingAs($driver)->get('/mobile-sales')->assertStatus(200);
        $boot = $this->actingAs($driver)->getJson('/api/mobile/bootstrap')->assertStatus(200);
        $this->assertStringNotContainsString('harga_beli_per_kg', $boot->getContent());

        // Each role accesses its own module
        $this->actingAs($purchasing)->get('/pembelian')->assertStatus(200);
        $this->actingAs($warehouse)->get('/batch-stok')->assertStatus(200);
        $this->actingAs($warehouse)->get('/dispatch')->assertStatus(200);
        $this->actingAs($warehouse)->get('/armada')->assertStatus(200);
        $this->actingAs($finance)->get('/setoran-kas')->assertStatus(200);
        $this->actingAs($finance)->get('/jurnal-keuangan')->assertStatus(200);
        $this->actingAs($finance)->get('/hutang-piutang')->assertStatus(200);
        $this->actingAs($finance)->get('/laporan-laba-rugi')->assertStatus(200);
        $this->actingAs($hr)->get('/hrm/pegawai')->assertStatus(200);
        $this->actingAs($hr)->get('/hrm/presensi')->assertStatus(200);
        $this->actingAs($hr)->get('/hrm/payroll')->assertStatus(200);

        // Owner accesses everything including settings & audit trail
        $this->actingAs($owner)->get('/settings')->assertStatus(200);
        $this->actingAs($owner)->get('/aktivitas-user')->assertStatus(200);
        $this->actingAs($owner)->get('/barang')->assertStatus(200);
        $this->actingAs($owner)->get('/supplier')->assertStatus(200);
        $this->actingAs($owner)->get('/customer')->assertStatus(200);
    }

    public function test_end_to_end_erp_flow_from_purchasing_to_reconciliation_and_payroll(): void
    {
        $purchasing = $this->getUserByEmail('purchasing@gmail.com');
        $warehouse  = $this->getUserByEmail('warehouse@gmail.com');
        $driver     = $this->getUserByEmail('driver@gmail.com');
        $finance    = $this->getUserByEmail('finance@gmail.com');
        $hr         = $this->getUserByEmail('hr@gmail.com');

        $supplier = Supplier::firstOrFail();
        $barang   = Barang::where('kode_barang', 'KMD-004')->firstOrFail(); // Ketumbar Bulat
        $armada   = Armada::where('status', 'Tersedia')->firstOrFail();
        $custOk   = Customer::where('kode_pelanggan', 'PLG-004')->firstOrFail(); // Saldo 0, Limit 1jt
        $custMax  = Customer::where('kode_pelanggan', 'PLG-003')->firstOrFail(); // Saldo = Limit (blocked!)

        // 1. PURCHASING: Create PO -> Auto Generate Batch FIFO + HPP calculation
        $this->actingAs($purchasing)->post('/pembelian', [
            'tanggal_pembelian'       => now()->toDateString(),
            'supplier_id'             => $supplier->id,
            'barang_id'               => $barang->id,
            'berat_nota_kg'           => 100.00,
            'berat_timbang_gudang_kg' => 100.00,
            'grade'                   => 'Super',
            'harga_beli_per_kg'       => 20000,
            'biaya_angkut_awal'       => 100000,
            'status_bayar'            => 'Tunai',
        ])->assertRedirect(route('pembelian.index'));

        $batch = BatchStok::where('barang_id', $barang->id)->latest('id')->firstOrFail();
        $this->assertEquals(100.00, (float) $batch->sisa_berat_kg);
        $this->assertEquals(21000.00, (float) $batch->harga_beli_per_kg); // (2.000.000 + 100.000) / 100
        $this->assertStringStartsWith('BATCH-', $batch->kode_batch);

        // 2. WAREHOUSE: Record Susut Kering (2.50 kg) -> reduces batch & logs HPP loss
        $this->actingAs($warehouse)->post("/batch-stok/{$batch->id}/susut", [
            'tanggal'  => now()->toDateString(),
            'jenis'    => 'Susut Kering',
            'berat_kg' => 2.50,
            'keterangan' => 'Uji susut kadar air',
        ])->assertRedirect();

        $batch->refresh();
        $this->assertEquals(97.50, (float) $batch->sisa_berat_kg);
        $this->assertDatabaseHas('jurnal_keuangans', [
            'jenis_akun'     => 'Beban Susut Gudang',
            'referensi_kode' => $batch->kode_batch,
            'nominal'        => 52500.00, // 2.50 * 21000
        ]);

        // 3. DISPATCH: Check-Out Pagi (50.00 kg) + Driver Two-Way Verification
        $this->actingAs($warehouse)->post('/dispatch', [
            'tgl_muat'           => now()->format('Y-m-d\TH:i'),
            'armada_id'          => $armada->id,
            'driver_id'          => $driver->id,
            'batch_stok_id'      => $batch->id,
            'rute_wilayah'       => 'Desa Uji Coba ERP',
            'berat_dimuat_kg'    => 50.00,
            'harga_jual_rencana' => 28000,
        ])->assertRedirect(route('dispatch.index'));

        $dispatch = PengeluaranGudang::latest('id')->firstOrFail();
        $this->assertEquals('Menunggu Verifikasi', $dispatch->status);

        $this->actingAs($driver)->postJson("/dispatch/{$dispatch->id}/verifikasi")
            ->assertStatus(200)
            ->assertJson(['success' => true]);
        $dispatch->refresh();
        $this->assertEquals('Berjalan', $dispatch->status);

        // 4. MOBILE SALES OFFLINE-FIRST SYNC:
        // 4a. Test State Event 2: Credit limit block on custMax (saldo == limit)
        $blockedResp = $this->actingAs($driver)->postJson('/api/mobile/sync', [
            'sales' => [[
                'client_uuid'           => 'test-uuid-blocked-1',
                'pengeluaran_gudang_id' => $dispatch->id,
                'customer_id'           => $custMax->id,
                'berat_terjual_kg'      => 10.00,
                'harga_jual_per_kg'     => 28000,
                'tipe_bayar'            => 'Tempo',
                'synced_from_offline'   => true,
            ]],
        ]);
        $blockedResp->assertStatus(422);
        $this->assertCount(1, $blockedResp->json('rejected_sales'));

        // 4b. Test valid offline sales sync (Tunai 30 kg = Rp 840.000, Tempo 10 kg = Rp 280.000) + Idempotency
        $syncPayload = [
            'sales' => [
                [
                    'client_uuid'           => 'test-uuid-tunai-1',
                    'pengeluaran_gudang_id' => $dispatch->id,
                    'customer_id'           => $custOk->id,
                    'berat_terjual_kg'      => 30.00,
                    'harga_jual_per_kg'     => 28000,
                    'tipe_bayar'            => 'Tunai',
                    'synced_from_offline'   => true,
                ],
                [
                    'client_uuid'           => 'test-uuid-tempo-1',
                    'pengeluaran_gudang_id' => $dispatch->id,
                    'customer_id'           => $custOk->id,
                    'berat_terjual_kg'      => 10.00,
                    'harga_jual_per_kg'     => 28000,
                    'tipe_bayar'            => 'Tempo',
                    'synced_from_offline'   => true,
                ],
            ],
        ];
        $this->actingAs($driver)->postJson('/api/mobile/sync', $syncPayload)
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // Re-sending the exact same UUIDs must be idempotent (no duplicate sales!)
        $this->actingAs($driver)->postJson('/api/mobile/sync', $syncPayload)->assertStatus(200);
        $this->assertEquals(2, PenjualanHarian::where('pengeluaran_gudang_id', $dispatch->id)->count());

        $custOk->refresh();
        $this->assertEquals(280000.00, (float) $custOk->saldo_piutang);

        // 5. CHECK-IN SORE: 50 kg loaded, 40 kg sold, 9.25 kg returned => 0.75 kg Susut Jalan!
        $this->actingAs($warehouse)->post("/dispatch/{$dispatch->id}/check-in", [
            'sisa_kembali_kg' => 9.25,
            'bbm_liter'       => 8.0,
        ])->assertRedirect();

        $dispatch->refresh();
        $this->assertEquals('Selesai Check-In', $dispatch->status);
        $this->assertEquals(0.75, (float) $dispatch->susut_jalan_kg);

        // 6. FINANCE RECONCILIATION: Tunai 840.000 - OpEx 100.000 = Ekspektasi 740.000
        $this->actingAs($finance)->post('/setoran-kas', [
            'pengeluaran_gudang_id' => $dispatch->id,
            'biaya_bbm'             => 70000,
            'biaya_retribusi'       => 10000,
            'biaya_uang_makan'      => 20000,
            'total_uang_fisik'      => 740000,
        ])->assertRedirect(route('setoran-kas.index'));

        $setoran = SetoranKas::where('pengeluaran_gudang_id', $dispatch->id)->firstOrFail();
        $this->assertEquals('Valid', $setoran->status_verifikasi);
        $this->assertEquals(0.00, (float) $setoran->selisih);
        $dispatch->refresh();
        $this->assertEquals('Direkonsiliasi', $dispatch->status);

        // 7. HRM PAYROLL GENERATION & PAYMENT
        $periode = now()->format('Y-m');
        $this->actingAs($hr)->post('/hrm/payroll/generate', ['periode_bulan' => $periode])
            ->assertRedirect();

        $driverPayroll = Payroll::where('user_id', $driver->id)->where('periode_bulan', $periode)->firstOrFail();
        $this->assertGreaterThan(0, (float) $driverPayroll->premi_ritase);
        $this->assertGreaterThan(0, (float) $driverPayroll->insentif_kg);

        $this->actingAs($hr)->post("/hrm/payroll/{$driverPayroll->id}/bayar")->assertRedirect();
        $driverPayroll->refresh();
        $this->assertEquals('Dibayarkan', $driverPayroll->status);

        // 8. Slip Gaji PDF, Stock Opname, Presensi, Cicilan Piutang & Settings Update
        $this->actingAs($hr)->get("/hrm/payroll/{$driverPayroll->id}/slip")->assertStatus(200);
        $this->actingAs($warehouse)->post("/batch-stok/{$batch->id}/opname", [
            'tanggal'        => now()->toDateString(),
            'berat_fisik_kg' => (float) $batch->fresh()->sisa_berat_kg - 0.50,
        ])->assertRedirect();
        $this->actingAs($hr)->post('/hrm/presensi', [
            'user_id' => $driver->id,
            'tanggal' => now()->toDateString(),
            'status'  => 'Hadir',
        ])->assertRedirect();
        $this->actingAs($finance)->post("/piutang/{$custOk->id}/bayar", [
            'nominal_bayar' => 100000,
        ])->assertRedirect();
        $this->assertEquals(180000.00, (float) $custOk->fresh()->saldo_piutang);
    }

    public function test_pdf_reports_and_daily_backup_command_work(): void
    {
        $owner = $this->getUserByEmail('superadmin@gmail.com');

        $pembelian = Pembelian::firstOrFail();
        $dispatch  = PengeluaranGudang::firstOrFail();

        $this->actingAs($owner)->get("/pembelian/{$pembelian->id}/print")->assertStatus(200);
        $this->actingAs($owner)->get("/dispatch/{$dispatch->id}/surat-jalan")->assertStatus(200);
        $this->actingAs($owner)->get('/laporan-laba-rugi/print')->assertStatus(200);

        $this->artisan('db:backup-daily')->assertSuccessful();
    }
}
