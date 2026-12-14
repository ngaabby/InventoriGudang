<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Settings / Kebijakan Owner
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('value', 255)->nullable();
            $table->string('label', 120)->nullable();
            $table->timestamps();
        });

        // Entitas Armada
        Schema::create('armadas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_armada', 15)->unique();
            $table->string('plat_nomor', 20)->unique();
            $table->enum('jenis_kendaraan', ['Pikap', 'Truk_Engkel', 'Motor_Gandeng'])->default('Pikap');
            $table->decimal('kapasitas_kg', 8, 2);
            $table->date('tgl_stnk')->nullable();
            $table->date('tgl_kir')->nullable();
            $table->decimal('konsumsi_bbm_km_l', 5, 2)->nullable();
            $table->enum('status', ['Tersedia', 'Beroperasi', 'Perawatan'])->default('Tersedia');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Entitas BatchStok (FIFO Inventory Lot)
        Schema::create('batch_stoks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_batch', 25)->unique(); // BATCH-YYYYMMDD-XXX
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->date('tgl_masuk');
            $table->enum('grade', ['Super', 'Medium', 'Campur/Reject'])->default('Medium');
            $table->decimal('berat_awal_kg', 8, 2);
            $table->decimal('sisa_berat_kg', 8, 2);
            $table->decimal('total_susut_kering_kg', 8, 2)->default(0);
            $table->decimal('total_busuk_kg', 8, 2)->default(0);
            $table->decimal('harga_beli_per_kg', 10, 2); // HPP awal per kg
            $table->enum('status', ['Aktif', 'Menipis', 'Habis'])->default('Aktif');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Entitas Pembelian (Purchasing / PO & Penerimaan)
        Schema::create('pembelians', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembelian', 25)->unique(); // PO-YYYYMMDD-XXX
            $table->date('tanggal_pembelian');
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('batch_stok_id')->nullable()->constrained('batch_stoks')->nullOnDelete();
            $table->decimal('berat_nota_kg', 8, 2);
            $table->decimal('berat_timbang_gudang_kg', 8, 2);
            $table->decimal('selisih_timbang_kg', 8, 2)->default(0);
            $table->enum('grade', ['Super', 'Medium', 'Campur/Reject'])->default('Medium');
            $table->decimal('harga_beli_per_kg', 10, 2);
            $table->decimal('biaya_angkut_awal', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2);
            $table->decimal('hpp_awal_per_kg', 10, 2);
            $table->enum('status_bayar', ['Tunai', 'Tempo'])->default('Tunai');
            $table->decimal('jumlah_dibayar', 12, 2)->default(0);
            $table->enum('status_lunas', ['Lunas', 'Belum Lunas'])->default('Lunas');
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Pencatatan Susut Bobot, Barang Busuk & Stock Opname
        Schema::create('susut_stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_stok_id')->constrained('batch_stoks')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis', ['Susut Kering', 'Barang Busuk', 'Stock Opname'])->default('Susut Kering');
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('nilai_kerugian_hpp', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Entitas PengeluaranGudang (Dispatch / Handover Armada)
        Schema::create('pengeluaran_gudangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_dispatch', 25)->unique(); // DSP-YYYYMMDD-XXX
            $table->dateTime('tgl_muat');
            $table->foreignId('armada_id')->constrained('armadas')->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('batch_stok_id')->constrained('batch_stoks')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->string('rute_wilayah', 150);
            $table->decimal('berat_dimuat_kg', 8, 2);
            $table->decimal('harga_jual_rencana', 10, 2)->default(0);
            $table->decimal('sisa_kembali_kg', 8, 2)->nullable();
            $table->decimal('susut_jalan_kg', 8, 2)->default(0);
            $table->decimal('bbm_liter', 6, 2)->nullable();
            $table->boolean('verifikasi_driver')->default(false);
            $table->dateTime('waktu_verifikasi_driver')->nullable();
            $table->dateTime('waktu_checkin')->nullable();
            $table->enum('status', ['Menunggu Verifikasi', 'Berjalan', 'Selesai Check-In', 'Direkonsiliasi'])->default('Menunggu Verifikasi');
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Entitas PenjualanHarian (Sales & Mobile Offline-First)
        Schema::create('penjualan_harians', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penjualan', 25)->unique(); // TRX-YYYYMMDD-XXXX
            $table->string('client_uuid', 64)->nullable()->unique();
            $table->foreignId('pengeluaran_gudang_id')->constrained('pengeluaran_gudangs')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_transaksi');
            $table->decimal('berat_terjual_kg', 8, 2);
            $table->decimal('harga_jual_per_kg', 10, 2);
            $table->decimal('subtotal', 12, 2);
            $table->enum('tipe_bayar', ['Tunai', 'Tempo'])->default('Tunai');
            $table->boolean('synced_from_offline')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Cicilan Piutang / Kasbon Warung
        Schema::create('pembayaran_piutangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran', 25)->unique(); // CIC-YYYYMMDD-XXX
            $table->string('client_uuid', 64)->nullable()->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('pengeluaran_gudang_id')->nullable()->constrained('pengeluaran_gudangs')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_bayar');
            $table->decimal('nominal_bayar', 12, 2);
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Entitas SetoranKas (Rekonsiliasi Akhir Hari)
        Schema::create('setoran_kas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_setoran', 25)->unique(); // STR-YYYYMMDD-XXX
            $table->foreignId('pengeluaran_gudang_id')->unique()->constrained('pengeluaran_gudangs')->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('tanggal_setoran');
            $table->decimal('total_penjualan_tunai', 12, 2)->default(0);
            $table->decimal('total_penjualan_tempo', 12, 2)->default(0);
            $table->decimal('total_cicilan_piutang', 12, 2)->default(0);
            $table->decimal('biaya_bbm', 12, 2)->default(0);
            $table->decimal('biaya_retribusi', 12, 2)->default(0);
            $table->decimal('biaya_uang_makan', 12, 2)->default(0);
            $table->decimal('biaya_timbang_jalan', 12, 2)->default(0);
            $table->decimal('biaya_opex_lain', 12, 2)->default(0);
            $table->decimal('total_biaya_opex', 12, 2)->default(0);
            $table->decimal('ekspektasi_setoran', 12, 2)->default(0);
            $table->decimal('total_uang_fisik', 12, 2)->default(0);
            $table->decimal('selisih', 12, 2)->default(0);
            $table->enum('status_verifikasi', ['Valid', 'Selisih'])->default('Valid');
            $table->text('catatan')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Entitas JurnalKeuangan (Financial Ledger)
        Schema::create('jurnal_keuangans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jurnal', 25)->unique(); // JRN-YYYYMMDD-XXX
            $table->dateTime('tanggal');
            $table->enum('kategori', ['Masuk', 'Keluar']);
            $table->string('jenis_akun', 60);
            $table->string('referensi_kode', 40)->nullable();
            $table->foreignId('setoran_kas_id')->nullable()->constrained('setoran_kas')->nullOnDelete();
            $table->text('keterangan');
            $table->decimal('nominal', 12, 2);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Modul HRM: Presensi Harian & Jadwal Rute
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpha'])->default('Hadir');
            $table->string('rute_tugas', 150)->nullable();
            $table->foreignId('armada_id')->nullable()->constrained('armadas')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'tanggal']);
        });

        // Modul HRM: Penggajian Bulanan (Payroll)
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('kode_payroll', 25)->unique(); // PAY-YYYYMM-XXX
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('periode_bulan', 7); // YYYY-MM
            $table->date('tanggal_generate');
            $table->integer('hari_hadir')->default(0);
            $table->integer('jumlah_ritase')->default(0);
            $table->decimal('total_kg_terjual', 10, 2)->default(0);
            $table->decimal('gaji_pokok', 12, 2)->default(0);
            $table->decimal('premi_ritase', 12, 2)->default(0);
            $table->decimal('insentif_kg', 12, 2)->default(0);
            $table->decimal('potongan_kasbon', 12, 2)->default(0);
            $table->decimal('total_gaji_bersih', 12, 2)->default(0);
            $table->enum('status', ['Draft', 'Dibayarkan'])->default('Draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'periode_bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('presensis');
        Schema::dropIfExists('jurnal_keuangans');
        Schema::dropIfExists('setoran_kas');
        Schema::dropIfExists('pembayaran_piutangs');
        Schema::dropIfExists('penjualan_harians');
        Schema::dropIfExists('pengeluaran_gudangs');
        Schema::dropIfExists('susut_stoks');
        Schema::dropIfExists('pembelians');
        Schema::dropIfExists('batch_stoks');
        Schema::dropIfExists('armadas');
        Schema::dropIfExists('settings');
    }
};
