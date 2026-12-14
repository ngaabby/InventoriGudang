<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'db:backup-daily';
    protected $description = 'Backup otomatis basis data ERP UD. Erick Tobing (NFR Ketersediaan - 23:59 WIB)';

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'backup_erp_ud_erick_tobing_' . now()->format('Ymd_His') . '.json';
        $tables = [
            'users', 'roles', 'settings', 'barangs', 'jenis', 'satuans',
            'suppliers', 'customers', 'armadas', 'batch_stoks', 'pembelians',
            'susut_stoks', 'pengeluaran_gudangs', 'penjualan_harians',
            'pembayaran_piutangs', 'setoran_kas', 'jurnal_keuangans',
            'presensis', 'payrolls'
        ];

        $dump = [
            'generated_at' => now()->toDateTimeString(),
            'app'          => 'ERP UD. Erick Tobing',
            'tables'       => [],
        ];

        foreach ($tables as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                $dump['tables'][$table] = DB::table($table)->get()->toArray();
            }
        }

        file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, json_encode($dump, JSON_PRETTY_PRINT));
        $this->info("Backup tersimpan: storage/app/backups/{$filename}");
        return self::SUCCESS;
    }
}
