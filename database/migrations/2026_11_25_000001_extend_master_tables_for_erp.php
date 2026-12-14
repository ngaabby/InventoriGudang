<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Extend users table (Entitas Pegawai)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'kode_pegawai')) {
                $table->string('kode_pegawai', 15)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'dokumen_identitas')) {
                $table->string('dokumen_identitas', 100)->nullable()->after('no_hp');
            }
            if (!Schema::hasColumn('users', 'gaji_pokok')) {
                $table->decimal('gaji_pokok', 12, 2)->default(0)->after('role_id');
            }
            if (!Schema::hasColumn('users', 'premi_per_ritase')) {
                $table->decimal('premi_per_ritase', 10, 2)->default(50000)->after('gaji_pokok');
            }
            if (!Schema::hasColumn('users', 'insentif_per_kg')) {
                $table->decimal('insentif_per_kg', 10, 2)->default(300)->after('premi_per_ritase');
            }
            if (!Schema::hasColumn('users', 'kasbon_karyawan')) {
                $table->decimal('kasbon_karyawan', 12, 2)->default(0)->after('insentif_per_kg');
            }
            if (!Schema::hasColumn('users', 'status_aktif')) {
                $table->boolean('status_aktif')->default(true)->after('kasbon_karyawan');
            }
        });

        // 2. Extend suppliers table (Entitas Supplier)
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'kode_supplier')) {
                $table->string('kode_supplier', 15)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('suppliers', 'kategori')) {
                $table->enum('kategori', ['Petani', 'Tengkulak', 'Pasar_Induk'])->default('Pasar_Induk')->after('supplier');
            }
            if (!Schema::hasColumn('suppliers', 'lokasi')) {
                $table->text('lokasi')->nullable()->after('kategori');
            }
        });

        // 3. Extend customers table (Entitas Pelanggan)
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'kode_pelanggan')) {
                $table->string('kode_pelanggan', 15)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('customers', 'kategori_pelanggan')) {
                $table->string('kategori_pelanggan', 50)->default('Warung Sembako')->after('customer');
            }
            if (!Schema::hasColumn('customers', 'alamat_perkampungan')) {
                $table->text('alamat_perkampungan')->nullable()->after('kategori_pelanggan');
            }
            if (!Schema::hasColumn('customers', 'limit_piutang')) {
                $table->decimal('limit_piutang', 12, 2)->default(0)->after('nomor_telepon');
            }
            if (!Schema::hasColumn('customers', 'saldo_piutang')) {
                $table->decimal('saldo_piutang', 12, 2)->default(0)->after('limit_piutang');
            }
        });

        // 4. Upgrade barangs table to decimal(10,2) precision (0.01 kg) + tolerance & default selling price
        DB::statement('ALTER TABLE barangs MODIFY stok DECIMAL(10,2) NULL DEFAULT 0.00');
        DB::statement('ALTER TABLE barangs MODIFY stok_minimum DECIMAL(10,2) NOT NULL DEFAULT 10.00');
        DB::statement('ALTER TABLE barangs MODIFY gambar VARCHAR(255) NULL');

        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'kode_barang')) {
                $table->string('kode_barang', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('barangs', 'toleransi_susut_persen')) {
                $table->decimal('toleransi_susut_persen', 5, 2)->default(2.00)->after('stok');
            }
            if (!Schema::hasColumn('barangs', 'harga_jual_default')) {
                $table->decimal('harga_jual_default', 10, 2)->default(0)->after('toleransi_susut_persen');
            }
        });

        // Also upgrade barang_masuks & barang_keluars quantities to DECIMAL(10,2) for backward compatibility
        DB::statement('ALTER TABLE barang_masuks MODIFY jumlah_masuk DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE barang_keluars MODIFY jumlah_keluar DECIMAL(10,2) NOT NULL');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kode_pegawai', 'no_hp', 'dokumen_identitas', 'gaji_pokok',
                'premi_per_ritase', 'insentif_per_kg', 'kasbon_karyawan', 'status_aktif'
            ]);
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['kode_supplier', 'kategori', 'lokasi']);
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['kode_pelanggan', 'kategori_pelanggan', 'alamat_perkampungan', 'limit_piutang', 'saldo_piutang']);
        });
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['kode_barang', 'toleransi_susut_persen', 'harga_jual_default']);
        });
    }
};
