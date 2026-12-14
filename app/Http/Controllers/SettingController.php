<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'nama_usaha'                   => Setting::getValue('nama_usaha', 'UD. Erick Tobing'),
            'alamat_usaha'                 => Setting::getValue('alamat_usaha', 'Jl. Pasar Induk Lau Cih No. 18, Medan Tuntungan'),
            'no_telp_usaha'                => Setting::getValue('no_telp_usaha', '0812-6000-8899'),
            'toleransi_susut_jalan_persen' => Setting::getValue('toleransi_susut_jalan_persen', '2.00'),
            'batas_umur_batch_hari'        => Setting::getValue('batas_umur_batch_hari', '5'),
        ];

        $barangs = Barang::orderBy('nama_barang')->get();

        $backupDir = storage_path('app/backups');
        $backups = [];
        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*.json');
            rsort($files);
            foreach (array_slice($files, 0, 10) as $f) {
                $backups[] = [
                    'name' => basename($f),
                    'size' => round(filesize($f) / 1024, 1) . ' KB',
                    'time' => date('d/m/Y H:i', filemtime($f)),
                ];
            }
        }

        return view('settings.index', compact('settings', 'barangs', 'backups'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha'                   => 'required|string|max:120',
            'alamat_usaha'                 => 'required|string|max:255',
            'no_telp_usaha'                => 'required|string|max:30',
            'toleransi_susut_jalan_persen' => 'required|numeric|min:0|max:20',
            'batas_umur_batch_hari'        => 'required|integer|min:1|max:60',
            'komoditas_toleransi'          => 'nullable|array',
            'komoditas_harga'              => 'nullable|array',
        ]);

        Setting::setValue('nama_usaha', $validated['nama_usaha']);
        Setting::setValue('alamat_usaha', $validated['alamat_usaha']);
        Setting::setValue('no_telp_usaha', $validated['no_telp_usaha']);
        Setting::setValue('toleransi_susut_jalan_persen', $validated['toleransi_susut_jalan_persen']);
        Setting::setValue('batas_umur_batch_hari', $validated['batas_umur_batch_hari']);

        foreach ($request->input('komoditas_toleransi', []) as $barangId => $tol) {
            $harga = $request->input("komoditas_harga.{$barangId}");
            Barang::where('id', $barangId)->update([
                'toleransi_susut_persen' => round((float) $tol, 2),
                'harga_jual_default'     => round((float) $harga, 2),
            ]);
        }

        return back()->with('success', 'Kebijakan toleransi susut & pengaturan ERP berhasil disimpan!');
    }

    public function runBackup()
    {
        Artisan::call('db:backup-daily');
        return back()->with('success', 'Backup database manual berhasil dibuat di storage/app/backups!');
    }
}
