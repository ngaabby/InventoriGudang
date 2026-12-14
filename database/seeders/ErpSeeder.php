<?php

namespace Database\Seeders;

use App\Models\Armada;
use App\Models\Barang;
use App\Models\BatchStok;
use App\Models\Customer;
use App\Models\Jenis;
use App\Models\JurnalKeuangan;
use App\Models\PembayaranPiutang;
use App\Models\Pembelian;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\Presensi;
use App\Models\Role;
use App\Models\Satuan;
use App\Models\SetoranKas;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\SusutStok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ErpSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings / Kebijakan Owner
        $settings = [
            ['key' => 'nama_usaha', 'value' => 'UD. Erick Tobing', 'label' => 'Nama Usaha Dagang'],
            ['key' => 'alamat_usaha', 'value' => 'Jl. Pasar Induk Lau Cih No. 18, Medan Tuntungan', 'label' => 'Alamat Gudang Utama'],
            ['key' => 'no_telp_usaha', 'value' => '0812-6000-8899', 'label' => 'Nomor Telepon Usaha'],
            ['key' => 'toleransi_susut_jalan_persen', 'value' => '2.00', 'label' => 'Batas Toleransi Susut Jalan Default (%)'],
            ['key' => 'batas_umur_batch_hari', 'value' => '5', 'label' => 'Batas Peringatan Umur Simpan Batch (Hari)'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        // 2. Roles (6 PRD Roles + keep legacy roles)
        $roleSuperadmin = Role::updateOrCreate(['role' => 'superadmin'], [
            'deskripsi' => 'Pemilik Usaha / Owner (Superadmin) — Akses penuh Executive Dashboard, kebijakan susut, otorisasi transaksi & audit trail'
        ]);
        Role::firstOrCreate(['role' => 'kepala gudang'], [
            'deskripsi' => 'Kepala gudang memiliki akses laporan stok, barang masuk, barang keluar, dan aktivitas user'
        ]);
        Role::firstOrCreate(['role' => 'admin gudang'], [
            'deskripsi' => 'Admin gudang memiliki akses kelola data master dan transaksi gudang'
        ]);
        $rolePurchasing = Role::updateOrCreate(['role' => 'purchasing'], [
            'deskripsi' => 'Bagian Pengadaan (Purchasing Officer) — Modul Pembelian (PO), Quality Check & Manajemen Supplier'
        ]);
        $roleWarehouse = Role::updateOrCreate(['role' => 'warehouse'], [
            'deskripsi' => 'Staf Gudang (Warehouse Officer) — Modul Batch FIFO, Sortasi/Susut Bobot, Stock Opname & Handover Armada'
        ]);
        $roleDriver = Role::updateOrCreate(['role' => 'driver'], [
            'deskripsi' => 'Staf Distribusi (Driver / Sales Lapangan) — Aplikasi Mobile Penjualan Offline-First, Cetak Struk & Fleet'
        ]);
        $roleFinance = Role::updateOrCreate(['role' => 'finance'], [
            'deskripsi' => 'Staf Keuangan / Kasir (Finance Admin) — Rekonsiliasi Setoran Kas, OpEx, Hutang-Piutang & Laporan Laba Rugi'
        ]);
        $roleHr = Role::updateOrCreate(['role' => 'hr'], [
            'deskripsi' => 'Manajer Operasional / HR (HR Officer) — Manajemen Pegawai, Presensi Harian, Jadwal Rute & Penggajian'
        ]);

        // 3. Users / Pegawai (All password = 1234)
        $owner = User::updateOrCreate(['email' => 'superadmin@gmail.com'], [
            'kode_pegawai'     => 'PGW-001',
            'name'             => 'Erick Tobing (Owner)',
            'no_hp'            => '081260008899',
            'dokumen_identitas'=> 'KTP-1271010101850001',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleSuperadmin->id,
            'gaji_pokok'       => 8000000,
            'premi_per_ritase' => 0,
            'insentif_per_kg'  => 0,
            'kasbon_karyawan'  => 0,
            'status_aktif'     => true,
        ]);

        // Ensure existing legacy users have kode_pegawai & gaji_pokok
        $kg = User::where('email', 'kepalagudang@gmail.com')->first();
        if ($kg && !$kg->kode_pegawai) {
            $kg->update(['kode_pegawai' => 'PGW-002', 'no_hp' => '081260001002', 'gaji_pokok' => 4200000, 'status_aktif' => true]);
        }
        $ag = User::where('email', 'admin@gmail.com')->first();
        if ($ag && !$ag->kode_pegawai) {
            $ag->update(['kode_pegawai' => 'PGW-003', 'no_hp' => '081260001003', 'gaji_pokok' => 3500000, 'status_aktif' => true]);
        }

        $purchasing = User::updateOrCreate(['email' => 'purchasing@gmail.com'], [
            'kode_pegawai'     => 'PGW-004',
            'name'             => 'Budi Santoso (Purchasing)',
            'no_hp'            => '081370002004',
            'dokumen_identitas'=> 'KTP-1271020506920002',
            'password'         => bcrypt('1234'),
            'role_id'          => $rolePurchasing->id,
            'gaji_pokok'       => 3800000,
            'premi_per_ritase' => 0,
            'insentif_per_kg'  => 0,
            'kasbon_karyawan'  => 0,
            'status_aktif'     => true,
        ]);

        $warehouse = User::updateOrCreate(['email' => 'warehouse@gmail.com'], [
            'kode_pegawai'     => 'PGW-005',
            'name'             => 'Hendra Wijaya (Warehouse)',
            'no_hp'            => '081370002005',
            'dokumen_identitas'=> 'KTP-1271031203940003',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleWarehouse->id,
            'gaji_pokok'       => 3500000,
            'premi_per_ritase' => 0,
            'insentif_per_kg'  => 0,
            'kasbon_karyawan'  => 200000,
            'status_aktif'     => true,
        ]);

        $driver1 = User::updateOrCreate(['email' => 'driver@gmail.com'], [
            'kode_pegawai'     => 'PGW-006',
            'name'             => 'Riko Simanjuntak (Driver)',
            'no_hp'            => '085270002006',
            'dokumen_identitas'=> 'SIM-B1-9204120045',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleDriver->id,
            'gaji_pokok'       => 2800000,
            'premi_per_ritase' => 75000,
            'insentif_per_kg'  => 250,
            'kasbon_karyawan'  => 300000,
            'status_aktif'     => true,
        ]);

        $driver2 = User::updateOrCreate(['email' => 'driver2@gmail.com'], [
            'kode_pegawai'     => 'PGW-007',
            'name'             => 'Dedi Pratama (Driver)',
            'no_hp'            => '085270002007',
            'dokumen_identitas'=> 'SIM-A-9508190088',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleDriver->id,
            'gaji_pokok'       => 2600000,
            'premi_per_ritase' => 60000,
            'insentif_per_kg'  => 200,
            'kasbon_karyawan'  => 0,
            'status_aktif'     => true,
        ]);

        $finance = User::updateOrCreate(['email' => 'finance@gmail.com'], [
            'kode_pegawai'     => 'PGW-008',
            'name'             => 'Sari Siregar (Finance)',
            'no_hp'            => '081270002008',
            'dokumen_identitas'=> 'KTP-1271042107960004',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleFinance->id,
            'gaji_pokok'       => 4000000,
            'premi_per_ritase' => 0,
            'insentif_per_kg'  => 0,
            'kasbon_karyawan'  => 0,
            'status_aktif'     => true,
        ]);

        $hr = User::updateOrCreate(['email' => 'hr@gmail.com'], [
            'kode_pegawai'     => 'PGW-009',
            'name'             => 'Lina Marpaung (HR)',
            'no_hp'            => '081270002009',
            'dokumen_identitas'=> 'KTP-1271051402950005',
            'password'         => bcrypt('1234'),
            'role_id'          => $roleHr->id,
            'gaji_pokok'       => 4000000,
            'premi_per_ritase' => 0,
            'insentif_per_kg'  => 0,
            'kasbon_karyawan'  => 0,
            'status_aktif'     => true,
        ]);

        // 4. Master Jenis & Satuan Komoditas Bawang & Rempah
        $jenisBawang = Jenis::firstOrCreate(['jenis_barang' => 'Bawang'], ['user_id' => $owner->id]);
        $jenisRempah = Jenis::firstOrCreate(['jenis_barang' => 'Rempah Dapur'], ['user_id' => $owner->id]);

        $satuanKg = Satuan::firstOrCreate(['satuan' => 'Kg'], ['user_id' => $owner->id]);
        Satuan::firstOrCreate(['satuan' => 'Kuintal'], ['user_id' => $owner->id]);
        Satuan::firstOrCreate(['satuan' => 'Karung'], ['user_id' => $owner->id]);

        // 5. Master Komoditas (Barangs)
        $komoditasData = [
            ['kode_barang' => 'KMD-001', 'nama_barang' => 'Bawang Merah Brebes', 'deskripsi' => 'Bawang merah kualitas unggulan kadar air sedang', 'jenis_id' => $jenisBawang->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 50.00, 'toleransi_susut_persen' => 2.50, 'harga_jual_default' => 36000],
            ['kode_barang' => 'KMD-002', 'nama_barang' => 'Bawang Putih Honan', 'deskripsi' => 'Bawang putih impor grade bersih untuk pasar & warung', 'jenis_id' => $jenisBawang->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 40.00, 'toleransi_susut_persen' => 2.00, 'harga_jual_default' => 40000],
            ['kode_barang' => 'KMD-003', 'nama_barang' => 'Kemiri Kupas', 'deskripsi' => 'Kemiri kupas kering utuh untuk bumbu dapur', 'jenis_id' => $jenisRempah->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 25.00, 'toleransi_susut_persen' => 1.00, 'harga_jual_default' => 52000],
            ['kode_barang' => 'KMD-004', 'nama_barang' => 'Ketumbar Bulat', 'deskripsi' => 'Ketumbar kering wangi hasil sortasi', 'jenis_id' => $jenisRempah->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 20.00, 'toleransi_susut_persen' => 1.00, 'harga_jual_default' => 28000],
            ['kode_barang' => 'KMD-005', 'nama_barang' => 'Jahe Emprit', 'deskripsi' => 'Jahe segar dari petani Tanah Karo', 'jenis_id' => $jenisRempah->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 30.00, 'toleransi_susut_persen' => 3.00, 'harga_jual_default' => 32000],
            ['kode_barang' => 'KMD-006', 'nama_barang' => 'Kunyit Segar', 'deskripsi' => 'Kunyit kuning tua segar untuk pedagang sayur', 'jenis_id' => $jenisRempah->id, 'satuan_id' => $satuanKg->id, 'stok_minimum' => 25.00, 'toleransi_susut_persen' => 3.00, 'harga_jual_default' => 18000],
        ];
        $barangs = [];
        foreach ($komoditasData as $kd) {
            $barangs[$kd['kode_barang']] = Barang::updateOrCreate(
                ['kode_barang' => $kd['kode_barang']],
                array_merge($kd, ['user_id' => $owner->id])
            );
        }

        // 6. Suppliers (Pasar Induk, Petani, Tengkulak)
        $sup1 = Supplier::updateOrCreate(['kode_supplier' => 'SUP-001'], [
            'supplier'      => 'UD. Maju Pasar Induk Lau Cih',
            'kategori'      => 'Pasar_Induk',
            'lokasi'        => 'Pasar Induk Lau Cih Blok B-12, Medan',
            'nomor_telepon' => '081264110011',
            'user_id'       => $purchasing->id,
        ]);
        $sup2 = Supplier::updateOrCreate(['kode_supplier' => 'SUP-002'], [
            'supplier'      => 'Kelompok Tani Sinar Karo',
            'kategori'      => 'Petani',
            'lokasi'        => 'Kec. Berastagi, Kab. Karo',
            'nomor_telepon' => '081364110022',
            'user_id'       => $purchasing->id,
        ]);
        $sup3 = Supplier::updateOrCreate(['kode_supplier' => 'SUP-003'], [
            'supplier'      => 'H. Rahmat (Tengkulak Rempah)',
            'kategori'      => 'Tengkulak',
            'lokasi'        => 'Pasar MMTC Pancing, Deli Serdang',
            'nomor_telepon' => '085264110033',
            'user_id'       => $purchasing->id,
        ]);

        // 7. Customers / Pelanggan Perkampungan (with Limit Piutang & Saldo Kasbon)
        $cust1 = Customer::updateOrCreate(['kode_pelanggan' => 'PLG-001'], [
            'customer'            => 'Warung Sembako Bu Tini',
            'kategori_pelanggan'  => 'Warung Sembako',
            'alamat_perkampungan' => 'Desa Simalingkar A, Kec. Pancur Batu',
            'nomor_telepon'       => '081265001101',
            'limit_piutang'       => 1500000,
            'saldo_piutang'       => 450000,
            'user_id'             => $owner->id,
        ]);
        $cust2 = Customer::updateOrCreate(['kode_pelanggan' => 'PLG-002'], [
            'customer'            => 'Kios Pasar Pak Jaya',
            'kategori_pelanggan'  => 'Pedagang Pasar',
            'alamat_perkampungan' => 'Pasar Tradisional Pancur Batu, Deli Serdang',
            'nomor_telepon'       => '081265001102',
            'limit_piutang'       => 2500000,
            'saldo_piutang'       => 1200000,
            'user_id'             => $owner->id,
        ]);
        $cust3 = Customer::updateOrCreate(['kode_pelanggan' => 'PLG-003'], [
            'customer'            => 'Pedagang Sayur Mak Ucok',
            'kategori_pelanggan'  => 'Pedagang Sayur Keliling',
            'alamat_perkampungan' => 'Desa Namo Rambe, Kec. Namo Rambe',
            'nomor_telepon'       => '081265001103',
            'limit_piutang'       => 800000,
            'saldo_piutang'       => 800000, // At credit limit to test State Event block!
            'user_id'             => $owner->id,
        ]);
        $cust4 = Customer::updateOrCreate(['kode_pelanggan' => 'PLG-004'], [
            'customer'            => 'Warung Ibu Rosma',
            'kategori_pelanggan'  => 'Warung Sembako',
            'alamat_perkampungan' => 'Desa Sibiru-biru, Kec. Sibiru-biru',
            'nomor_telepon'       => '081265001104',
            'limit_piutang'       => 1000000,
            'saldo_piutang'       => 0,
            'user_id'             => $owner->id,
        ]);

        // 8. Armada (Fleet)
        $armada1 = Armada::updateOrCreate(['kode_armada' => 'ARM-001'], [
            'plat_nomor'        => 'BK 8124 ET',
            'jenis_kendaraan'   => 'Truk_Engkel',
            'kapasitas_kg'      => 2500.00,
            'tgl_stnk'          => now()->addMonths(8)->toDateString(),
            'tgl_kir'           => now()->addMonths(4)->toDateString(),
            'konsumsi_bbm_km_l' => 8.50,
            'status'            => 'Beroperasi',
            'catatan'           => 'Armada utama rute Pancur Batu & Namo Rambe',
        ]);
        $armada2 = Armada::updateOrCreate(['kode_armada' => 'ARM-002'], [
            'plat_nomor'        => 'BK 8459 ET',
            'jenis_kendaraan'   => 'Pikap',
            'kapasitas_kg'      => 1200.00,
            'tgl_stnk'          => now()->addMonths(5)->toDateString(),
            'tgl_kir'           => now()->addDays(25)->toDateString(),
            'konsumsi_bbm_km_l' => 11.00,
            'status'            => 'Tersedia',
            'catatan'           => 'Pikap L300 rute Sibiru-biru & Deli Tua',
        ]);
        Armada::updateOrCreate(['kode_armada' => 'ARM-003'], [
            'plat_nomor'        => 'BK 4021 ET',
            'jenis_kendaraan'   => 'Motor_Gandeng',
            'kapasitas_kg'      => 350.00,
            'tgl_stnk'          => now()->addMonths(10)->toDateString(),
            'tgl_kir'           => null,
            'konsumsi_bbm_km_l' => 28.00,
            'status'            => 'Tersedia',
            'catatan'           => 'Motor bak untuk gang sempit perkampungan',
        ]);

        // Only seed transactional demo data once so repeated runs stay clean
        if (BatchStok::count() === 0) {
            $sixDaysAgo = Carbon::today()->subDays(6);
            $twoDaysAgo = Carbon::today()->subDays(2);
            $yesterday  = Carbon::yesterday();
            $today      = Carbon::today();

            // Batch 1 (Aged 6 days -> triggers State Event warning Umur Batch > 5 hari!)
            $b1 = BatchStok::create([
                'kode_batch'            => 'BATCH-' . $sixDaysAgo->format('Ymd') . '-001',
                'barang_id'             => $barangs['KMD-001']->id,
                'supplier_id'           => $sup1->id,
                'tgl_masuk'             => $sixDaysAgo->toDateString(),
                'grade'                 => 'Super',
                'berat_awal_kg'         => 500.00,
                'sisa_berat_kg'         => 185.50,
                'total_susut_kering_kg' => 10.50,
                'total_busuk_kg'        => 4.00,
                'harga_beli_per_kg'     => 28500.00,
                'status'                => 'Aktif',
                'user_id'               => $purchasing->id,
            ]);
            Pembelian::create([
                'kode_pembelian'          => 'PO-' . $sixDaysAgo->format('Ymd') . '-001',
                'tanggal_pembelian'       => $sixDaysAgo->toDateString(),
                'supplier_id'             => $sup1->id,
                'barang_id'               => $barangs['KMD-001']->id,
                'batch_stok_id'           => $b1->id,
                'berat_nota_kg'           => 502.00,
                'berat_timbang_gudang_kg' => 500.00,
                'selisih_timbang_kg'      => -2.00,
                'grade'                   => 'Super',
                'harga_beli_per_kg'       => 28000.00,
                'biaya_angkut_awal'       => 194000.00,
                'total_bayar'             => 14250000.00,
                'hpp_awal_per_kg'         => 28500.00,
                'status_bayar'            => 'Tunai',
                'jumlah_dibayar'          => 14250000.00,
                'status_lunas'            => 'Lunas',
                'catatan'                 => 'Pengadaan bawang merah Brebes dari Pasar Induk',
                'user_id'                 => $purchasing->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Pembelian Komoditas', 14250000, 'Pembelian Tunai Bawang Merah Brebes (500 kg)', 'PO-' . $sixDaysAgo->format('Ymd') . '-001', null, $purchasing->id, $sixDaysAgo);

            // Susut gudang & busuk pada Batch 1
            SusutStok::create([
                'batch_stok_id'      => $b1->id,
                'tanggal'            => $twoDaysAgo->toDateString(),
                'jenis'              => 'Susut Kering',
                'berat_kg'           => 10.50,
                'nilai_kerugian_hpp' => 299250.00,
                'keterangan'         => 'Penyusutan kadar air alami hari ke-4 penyimpanan gudang',
                'user_id'            => $warehouse->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Beban Susut Gudang', 299250, 'Susut kering 10.50 kg pada ' . $b1->kode_batch, $b1->kode_batch, null, $warehouse->id, $twoDaysAgo);

            SusutStok::create([
                'batch_stok_id'      => $b1->id,
                'tanggal'            => $yesterday->toDateString(),
                'jenis'              => 'Barang Busuk',
                'berat_kg'           => 4.00,
                'nilai_kerugian_hpp' => 114000.00,
                'keterangan'         => 'Sortasi bawang busuk / afkir (waste mark-down)',
                'user_id'            => $warehouse->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Beban Susut Gudang', 114000, 'Waste busuk 4.00 kg pada ' . $b1->kode_batch, $b1->kode_batch, null, $warehouse->id, $yesterday);

            // Batch 2 (Bawang Putih — Tempo purchase to show Buku Hutang Supplier!)
            $b2 = BatchStok::create([
                'kode_batch'            => 'BATCH-' . $twoDaysAgo->format('Ymd') . '-001',
                'barang_id'             => $barangs['KMD-002']->id,
                'supplier_id'           => $sup3->id,
                'tgl_masuk'             => $twoDaysAgo->toDateString(),
                'grade'                 => 'Super',
                'berat_awal_kg'         => 300.00,
                'sisa_berat_kg'         => 220.00,
                'total_susut_kering_kg' => 0,
                'total_busuk_kg'        => 0,
                'harga_beli_per_kg'     => 32500.00,
                'status'                => 'Aktif',
                'user_id'               => $purchasing->id,
            ]);
            Pembelian::create([
                'kode_pembelian'          => 'PO-' . $twoDaysAgo->format('Ymd') . '-001',
                'tanggal_pembelian'       => $twoDaysAgo->toDateString(),
                'supplier_id'             => $sup3->id,
                'barang_id'               => $barangs['KMD-002']->id,
                'batch_stok_id'           => $b2->id,
                'berat_nota_kg'           => 300.00,
                'berat_timbang_gudang_kg' => 300.00,
                'selisih_timbang_kg'      => 0.00,
                'grade'                   => 'Super',
                'harga_beli_per_kg'       => 32000.00,
                'biaya_angkut_awal'       => 150000.00,
                'total_bayar'             => 9750000.00,
                'hpp_awal_per_kg'         => 32500.00,
                'status_bayar'            => 'Tempo',
                'jumlah_dibayar'          => 4000000.00,
                'status_lunas'            => 'Belum Lunas',
                'catatan'                 => 'Pembelian tempo 7 hari, DP 4 juta',
                'user_id'                 => $purchasing->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Pembayaran Hutang Supplier', 4000000, 'DP Pembelian Tempo Bawang Putih Honan', 'PO-' . $twoDaysAgo->format('Ymd') . '-001', null, $purchasing->id, $twoDaysAgo);

            // Batch 3 (Jahe Emprit dari Petani Karo)
            $b3 = BatchStok::create([
                'kode_batch'            => 'BATCH-' . $yesterday->format('Ymd') . '-001',
                'barang_id'             => $barangs['KMD-005']->id,
                'supplier_id'           => $sup2->id,
                'tgl_masuk'             => $yesterday->toDateString(),
                'grade'                 => 'Medium',
                'berat_awal_kg'         => 200.00,
                'sisa_berat_kg'         => 200.00,
                'total_susut_kering_kg' => 0,
                'total_busuk_kg'        => 0,
                'harga_beli_per_kg'     => 24000.00,
                'status'                => 'Aktif',
                'user_id'               => $purchasing->id,
            ]);
            Pembelian::create([
                'kode_pembelian'          => 'PO-' . $yesterday->format('Ymd') . '-001',
                'tanggal_pembelian'       => $yesterday->toDateString(),
                'supplier_id'             => $sup2->id,
                'barang_id'               => $barangs['KMD-005']->id,
                'batch_stok_id'           => $b3->id,
                'berat_nota_kg'           => 201.50,
                'berat_timbang_gudang_kg' => 200.00,
                'selisih_timbang_kg'      => -1.50,
                'grade'                   => 'Medium',
                'harga_beli_per_kg'       => 23500.00,
                'biaya_angkut_awal'       => 64750.00,
                'total_bayar'             => 4800000.00,
                'hpp_awal_per_kg'         => 24000.00,
                'status_bayar'            => 'Tunai',
                'jumlah_dibayar'          => 4800000.00,
                'status_lunas'            => 'Lunas',
                'catatan'                 => 'Panen langsung petani Tanah Karo',
                'user_id'                 => $purchasing->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Pembelian Komoditas', 4800000, 'Pembelian Tunai Jahe Emprit (200 kg)', 'PO-' . $yesterday->format('Ymd') . '-001', null, $purchasing->id, $yesterday);

            // Batch 4 (Kemiri Kupas — Menipis for minimum stock alert)
            $b4 = BatchStok::create([
                'kode_batch'            => 'BATCH-' . $yesterday->format('Ymd') . '-002',
                'barang_id'             => $barangs['KMD-003']->id,
                'supplier_id'           => $sup3->id,
                'tgl_masuk'             => $yesterday->toDateString(),
                'grade'                 => 'Super',
                'berat_awal_kg'         => 22.00,
                'sisa_berat_kg'         => 22.00,
                'total_susut_kering_kg' => 0,
                'total_busuk_kg'        => 0,
                'harga_beli_per_kg'     => 43000.00,
                'status'                => 'Menipis',
                'user_id'               => $purchasing->id,
            ]);
            Pembelian::create([
                'kode_pembelian'          => 'PO-' . $yesterday->format('Ymd') . '-002',
                'tanggal_pembelian'       => $yesterday->toDateString(),
                'supplier_id'             => $sup3->id,
                'barang_id'               => $barangs['KMD-003']->id,
                'batch_stok_id'           => $b4->id,
                'berat_nota_kg'           => 22.00,
                'berat_timbang_gudang_kg' => 22.00,
                'selisih_timbang_kg'      => 0,
                'grade'                   => 'Super',
                'harga_beli_per_kg'       => 43000.00,
                'biaya_angkut_awal'       => 0,
                'total_bayar'             => 946000.00,
                'hpp_awal_per_kg'         => 43000.00,
                'status_bayar'            => 'Tunai',
                'jumlah_dibayar'          => 946000.00,
                'status_lunas'            => 'Lunas',
                'user_id'                 => $purchasing->id,
            ]);
            JurnalKeuangan::record('Keluar', 'Pembelian Komoditas', 946000, 'Pembelian Tunai Kemiri Kupas (22 kg)', 'PO-' . $yesterday->format('Ymd') . '-002', null, $purchasing->id, $yesterday);

            // Sync all Barang.stok from batches
            foreach ($barangs as $barang) {
                $barang->syncStokFromBatches();
            }

            // Completed & Reconciled Dispatch (Yesterday) so P&L, SetoranKas & Payroll have rich live data!
            $disp1 = PengeluaranGudang::create([
                'kode_dispatch'           => 'DSP-' . $yesterday->format('Ymd') . '-001',
                'tgl_muat'                => $yesterday->copy()->setTime(6, 30),
                'armada_id'               => $armada1->id,
                'driver_id'               => $driver1->id,
                'batch_stok_id'           => $b1->id,
                'barang_id'               => $barangs['KMD-001']->id,
                'rute_wilayah'            => 'Kec. Pancur Batu & Desa Simalingkar',
                'berat_dimuat_kg'         => 200.00,
                'harga_jual_rencana'      => 36000.00,
                'sisa_kembali_kg'         => 18.00,
                'susut_jalan_kg'          => 2.00, // 200 = 180 terjual + 18 sisa + 2 susut jalan (1% <= 2.5% toleransi)
                'bbm_liter'               => 15.00,
                'verifikasi_driver'       => true,
                'waktu_verifikasi_driver' => $yesterday->copy()->setTime(6, 40),
                'waktu_checkin'           => $yesterday->copy()->setTime(16, 45),
                'status'                  => 'Direkonsiliasi',
                'catatan'                 => 'Rute harian berjalan lancar, susut jalan dalam batas toleransi',
                'user_id'                 => $warehouse->id,
            ]);

            PenjualanHarian::create([
                'kode_penjualan'        => 'TRX-' . $yesterday->format('Ymd') . '-0001',
                'pengeluaran_gudang_id' => $disp1->id,
                'customer_id'           => $cust1->id,
                'driver_id'             => $driver1->id,
                'tanggal_transaksi'     => $yesterday->copy()->setTime(8, 15),
                'berat_terjual_kg'      => 100.00,
                'harga_jual_per_kg'     => 36000.00,
                'subtotal'              => 3600000.00,
                'tipe_bayar'            => 'Tunai',
                'synced_from_offline'   => true,
            ]);
            PenjualanHarian::create([
                'kode_penjualan'        => 'TRX-' . $yesterday->format('Ymd') . '-0002',
                'pengeluaran_gudang_id' => $disp1->id,
                'customer_id'           => $cust2->id,
                'driver_id'             => $driver1->id,
                'tanggal_transaksi'     => $yesterday->copy()->setTime(10, 30),
                'berat_terjual_kg'      => 80.00,
                'harga_jual_per_kg'     => 36500.00,
                'subtotal'              => 2920000.00,
                'tipe_bayar'            => 'Tunai',
                'synced_from_offline'   => true,
            ]);

            // Cicilan piutang kemarin
            PembayaranPiutang::create([
                'kode_pembayaran'       => 'CIC-' . $yesterday->format('Ymd') . '-001',
                'customer_id'           => $cust1->id,
                'pengeluaran_gudang_id' => $disp1->id,
                'driver_id'             => $driver1->id,
                'tanggal_bayar'         => $yesterday->copy()->setTime(8, 20),
                'nominal_bayar'         => 250000.00,
                'keterangan'            => 'Cicilan kasbon minggu lalu oleh Warung Bu Tini',
                'user_id'               => $driver1->id,
            ]);

            // SetoranKas kemarin (Reconciled!)
            $setoran1 = SetoranKas::create([
                'kode_setoran'          => 'STR-' . $yesterday->format('Ymd') . '-001',
                'pengeluaran_gudang_id' => $disp1->id,
                'driver_id'             => $driver1->id,
                'tanggal_setoran'       => $yesterday->copy()->setTime(17, 10),
                'total_penjualan_tunai' => 6520000.00,
                'total_penjualan_tempo' => 0.00,
                'total_cicilan_piutang' => 250000.00,
                'biaya_bbm'             => 150000.00,
                'biaya_retribusi'       => 25000.00,
                'biaya_uang_makan'      => 45000.00,
                'biaya_timbang_jalan'   => 10000.00,
                'biaya_opex_lain'       => 0.00,
                'total_biaya_opex'      => 230000.00,
                'ekspektasi_setoran'    => 6540000.00,
                'total_uang_fisik'      => 6540000.00,
                'selisih'               => 0.00,
                'status_verifikasi'     => 'Valid',
                'catatan'               => 'Setoran pas, nota BBM & retribusi lengkap',
                'verified_by'           => $finance->id,
            ]);

            JurnalKeuangan::record('Masuk', 'Penjualan Tunai', 6520000, 'Penjualan tunai rute Pancur Batu (' . $disp1->kode_dispatch . ')', $setoran1->kode_setoran, $setoran1->id, $finance->id, $yesterday);
            JurnalKeuangan::record('Masuk', 'Cicilan Piutang', 250000, 'Cicilan kasbon pelanggan (' . $disp1->kode_dispatch . ')', $setoran1->kode_setoran, $setoran1->id, $finance->id, $yesterday);
            JurnalKeuangan::record('Keluar', 'Biaya Operasional (OpEx)', 230000, 'OpEx Lapangan (BBM, Retribusi, Makan, Timbang) ' . $disp1->kode_dispatch, $setoran1->kode_setoran, $setoran1->id, $finance->id, $yesterday);
            JurnalKeuangan::record('Keluar', 'Beban Susut Jalan', 57000, 'Susut jalan 2.00 kg @ Rp 28.500 pada ' . $disp1->kode_dispatch, $disp1->kode_dispatch, $setoran1->id, $warehouse->id, $yesterday);

            // Active Dispatch TODAY so Driver can immediately use Mobile Sales PWA & Check-In!
            $dispToday = PengeluaranGudang::create([
                'kode_dispatch'           => 'DSP-' . $today->format('Ymd') . '-001',
                'tgl_muat'                => $today->copy()->setTime(6, 15),
                'armada_id'               => $armada1->id,
                'driver_id'               => $driver1->id,
                'batch_stok_id'           => $b1->id,
                'barang_id'               => $barangs['KMD-001']->id,
                'rute_wilayah'            => 'Desa Namo Rambe & Sibiru-biru',
                'berat_dimuat_kg'         => 100.00,
                'harga_jual_rencana'      => 36000.00,
                'verifikasi_driver'       => true,
                'waktu_verifikasi_driver' => $today->copy()->setTime(6, 25),
                'status'                  => 'Berjalan',
                'catatan'                 => 'Prioritas FIFO Batch umur > 5 hari',
                'user_id'                 => $warehouse->id,
            ]);

            // Active Dispatch #2 (Today, Bawang Putih on Armada 2, Selesai Check-In waiting for Finance Reconciliation!)
            $dispCheckin = PengeluaranGudang::create([
                'kode_dispatch'           => 'DSP-' . $today->format('Ymd') . '-002',
                'tgl_muat'                => $today->copy()->setTime(6, 30),
                'armada_id'               => $armada2->id,
                'driver_id'               => $driver2->id,
                'batch_stok_id'           => $b2->id,
                'barang_id'               => $barangs['KMD-002']->id,
                'rute_wilayah'            => 'Pasar Deli Tua & Patumbak',
                'berat_dimuat_kg'         => 80.00,
                'harga_jual_rencana'      => 40000.00,
                'sisa_kembali_kg'         => 14.50,
                'susut_jalan_kg'          => 0.50,
                'bbm_liter'               => 10.00,
                'verifikasi_driver'       => true,
                'waktu_verifikasi_driver' => $today->copy()->setTime(6, 35),
                'waktu_checkin'           => $today->copy()->setTime(15, 30),
                'status'                  => 'Selesai Check-In',
                'catatan'                 => 'Siap direkonsiliasi oleh Finance Admin',
                'user_id'                 => $warehouse->id,
            ]);
            PenjualanHarian::create([
                'kode_penjualan'        => 'TRX-' . $today->format('Ymd') . '-0001',
                'pengeluaran_gudang_id' => $dispCheckin->id,
                'customer_id'           => $cust4->id,
                'driver_id'             => $driver2->id,
                'tanggal_transaksi'     => $today->copy()->setTime(9, 10),
                'berat_terjual_kg'      => 65.00,
                'harga_jual_per_kg'     => 40000.00,
                'subtotal'              => 2600000.00,
                'tipe_bayar'            => 'Tunai',
                'synced_from_offline'   => false,
            ]);

            // Seed Presensi today & yesterday for HRM module
            foreach ([$purchasing, $warehouse, $driver1, $driver2, $finance, $hr] as $emp) {
                Presensi::firstOrCreate(
                    ['user_id' => $emp->id, 'tanggal' => $yesterday->toDateString()],
                    [
                        'jam_masuk'  => '06:00',
                        'jam_keluar' => '17:00',
                        'status'     => 'Hadir',
                        'rute_tugas' => $emp->id === $driver1->id ? 'Kec. Pancur Batu & Desa Simalingkar' : ($emp->id === $driver2->id ? 'Pasar Deli Tua' : 'Gudang Utama'),
                        'armada_id'  => $emp->id === $driver1->id ? $armada1->id : ($emp->id === $driver2->id ? $armada2->id : null),
                    ]
                );
                Presensi::firstOrCreate(
                    ['user_id' => $emp->id, 'tanggal' => $today->toDateString()],
                    [
                        'jam_masuk'  => '06:05',
                        'jam_keluar' => null,
                        'status'     => 'Hadir',
                        'rute_tugas' => $emp->id === $driver1->id ? 'Desa Namo Rambe & Sibiru-biru' : ($emp->id === $driver2->id ? 'Pasar Deli Tua & Patumbak' : 'Gudang Utama'),
                        'armada_id'  => $emp->id === $driver1->id ? $armada1->id : ($emp->id === $driver2->id ? $armada2->id : null),
                    ]
                );
            }
        }
    }
}
