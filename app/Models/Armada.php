<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Armada extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'kode_armada', 'plat_nomor', 'jenis_kendaraan', 'kapasitas_kg',
        'tgl_stnk', 'tgl_kir', 'konsumsi_bbm_km_l', 'status', 'catatan'
    ];

    protected $casts = [
        'kapasitas_kg'      => 'decimal:2',
        'konsumsi_bbm_km_l' => 'decimal:2',
        'tgl_stnk'          => 'date',
        'tgl_kir'           => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }

    public function pengeluaranGudangs()
    {
        return $this->hasMany(PengeluaranGudang::class, 'armada_id');
    }

    public static function generateKode(): string
    {
        $last = self::orderByDesc('id')->first();
        $num = 1;
        if ($last && preg_match('/ARM-(\d+)/', $last->kode_armada, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = self::count() + 1;
        }
        return 'ARM-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
