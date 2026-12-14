<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Supplier extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['kode_supplier', 'supplier', 'kategori', 'lokasi', 'nomor_telepon', 'user_id'];
    protected $guarded = ['id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_supplier', 'supplier', 'kategori', 'lokasi', 'nomor_telepon'])
            ->logOnlyDirty();
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class, 'supplier_id');
    }

    public static function generateKode(): string
    {
        $last = self::whereNotNull('kode_supplier')->orderByDesc('id')->first();
        $num = 1;
        if ($last && preg_match('/SUP-(\d+)/', $last->kode_supplier, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = self::count() + 1;
        }
        return 'SUP-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
